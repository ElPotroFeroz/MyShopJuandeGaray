<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    /**
     * Obtener identificador único del usuario (autenticado o sesión)
     */
    private function getUserId(): string
    {
        return auth()->id() ?? 'guest_' . session()->getId();
    }

    /**
     * Obtener o crear thread para el usuario usando sesión
     */
    private function getOrCreateThread(string $apiKey): string
    {
        $userId = $this->getUserId();
        $sessionKey = "chatbot.thread_id.{$userId}";
        $threadId = session($sessionKey);
        
        if (!$threadId) {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'OpenAI-Beta' => 'assistants=v2',
            ])->post('https://api.openai.com/v1/threads', []);

            if (!$response->successful()) {
                throw new \Exception("Error al crear thread: " . $response->body());
            }

            $threadData = $response->json();
            $threadId = $threadData['id'];
            session([$sessionKey => $threadId]);
        }

        return $threadId;
    }

    /**
     * Guardar mensaje en la sesión (limitado a últimos 10 mensajes)
     */
    /**
     * Extraer el texto de la respuesta del asistente de forma segura.
     * La API puede devolver content con varios bloques o tipos (text, image_file, etc.).
     */
    private function extractReplyFromMessage(array $message): string
    {
        $fallback = 'Lo siento, no pude generar una respuesta.';
        if (empty($message['content']) || ! is_array($message['content'])) {
            return $fallback;
        }
        $parts = [];
        foreach ($message['content'] as $block) {
            if (isset($block['type']) && $block['type'] === 'text' && isset($block['text']['value'])) {
                $v = trim((string) $block['text']['value']);
                if ($v !== '' && strtolower($v) !== 'undefined') {
                    $parts[] = $v;
                }
            }
        }
        $reply = implode("\n", $parts);
        if ($reply === '' || strtolower($reply) === 'undefined') {
            return $fallback;
        }
        return $reply;
    }

    private function saveMessage(string $role, string $content): void
    {
        $content = trim((string) $content);
        if ($content === '' || strtolower($content) === 'undefined') {
            return;
        }

        $userId = $this->getUserId();
        $sessionKey = "chatbot.messages.{$userId}";
        
        $messages = collect(session($sessionKey, []))
            ->push([
                'role' => $role,
                'content' => $content,
                'timestamp' => now()->toIso8601String(),
            ])
            ->take(-10) // Limitar a últimos 10 mensajes
            ->values()
            ->toArray();

        session([$sessionKey => $messages]);
    }

    /**
     * Obtener historial de mensajes desde la sesión
     */
    public function getHistory(Request $request): JsonResponse
    {
        try {
            $userId = $this->getUserId();
            $sessionKey = "chatbot.messages.{$userId}";
            $messages = session($sessionKey, []);

            // Filtrar mensajes con contenido inválido, null o "undefined"
            $originalCount = count($messages);
            $messages = collect($messages)->filter(function ($msg) {
                if (! isset($msg['role'], $msg['content'])) {
                    return false;
                }
                $c = trim((string) $msg['content']);
                return $c !== '' && strtolower($c) !== 'undefined';
            })->values()->toArray();

            if (count($messages) !== $originalCount) {
                session([$sessionKey => $messages]);
            }

            return response()->json([
                'history' => $messages,
            ]);
        } catch (\Exception $e) {
            Log::error("Error al obtener historial: " . $e->getMessage());
            
            return response()->json([
                'history' => [],
            ], 200);
        }
    }

    /**
     * Manejar las peticiones del chatbot
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'userId' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $message = $request->input('message');
        $apiKey = config('openai.api_key');
        $assistantId = config('openai.assistant_id');

        // Verificar que la API key esté configurada
        if (!$apiKey) {
            Log::error("OPENAI_API_KEY no está configurada. Verifica config/openai.php y .env");
            return response()->json([
                'error' => 'La API de OpenAI no está configurada. Por favor, configura OPENAI_API_KEY en tu archivo .env',
            ], 500);
        }

        try {
            // Obtener o crear thread para el usuario usando sesión
            $threadId = $this->getOrCreateThread($apiKey);
            
            // Guardar mensaje del usuario en la sesión
            $this->saveMessage('user', $message);

            // Añadir mensaje del usuario al thread
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'OpenAI-Beta' => 'assistants=v2',
            ])->post("https://api.openai.com/v1/threads/{$threadId}/messages", [
                'role' => 'user',
                'content' => $message,
            ]);

            if (!$response->successful()) {
                throw new \Exception("Error al añadir mensaje: " . $response->body());
            }

            // Ejecutar el asistente
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'OpenAI-Beta' => 'assistants=v2',
            ])->post("https://api.openai.com/v1/threads/{$threadId}/runs", [
                'assistant_id' => $assistantId,
            ]);

            if (!$response->successful()) {
                throw new \Exception("Error al ejecutar asistente: " . $response->body());
            }

            $runData = $response->json();
            $runId = $runData['id'];
            $runStatus = $runData['status'];

            Log::info("Ejecución creada: {$runId}, Estatus inicial: {$runStatus}");

            // Esperar a que la ejecución se complete
            $attempts = 0;
            $maxAttempts = 15;

            while ($runStatus !== 'completed' && $attempts < $maxAttempts) {
                sleep(2);
                
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'OpenAI-Beta' => 'assistants=v2',
                ])->get("https://api.openai.com/v1/threads/{$threadId}/runs/{$runId}");

                if (!$response->successful()) {
                    throw new \Exception("Error al verificar estado: " . $response->body());
                }

                $runData = $response->json();
                $runStatus = $runData['status'];
                $attempts++;
                Log::info("Intento {$attempts}, Status: {$runStatus}");
            }

            if ($runStatus !== 'completed') {
                throw new \Exception("La ejecución del asistente falló. Status: {$runStatus}");
            }

            // Obtener los mensajes del thread
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'OpenAI-Beta' => 'assistants=v2',
            ])->get("https://api.openai.com/v1/threads/{$threadId}/messages");

            if (!$response->successful()) {
                throw new \Exception("Error al obtener mensajes: " . $response->body());
            }

            $messagesData = $response->json();
            $messages = $messagesData['data'] ?? [];
            Log::info("Total de mensajes: " . count($messages));

            // Filtrar mensajes del asistente
            $assistantMessages = array_filter($messages, function ($msg) {
                return ($msg['role'] ?? '') === 'assistant';
            });

            if (empty($assistantMessages)) {
                throw new \Exception("No hay respuesta del asistente aún.");
            }

            // Obtener la última respuesta del asistente
            usort($assistantMessages, function ($a, $b) {
                return ($b['created_at'] ?? 0) <=> ($a['created_at'] ?? 0);
            });

            $latestMessage = reset($assistantMessages);
            $reply = $this->extractReplyFromMessage($latestMessage);

            // Guardar respuesta del asistente en la sesión (solo si es válida)
            $this->saveMessage('assistant', $reply);

            Log::info("Respuesta del asistente: {$reply}");

            return response()->json([
                'reply' => $reply,
            ]);

        } catch (\Exception $e) {
            Log::error("Error en chatbot: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            return response()->json([
                'error' => 'Error al generar la respuesta. Verifica los logs para más detalles.',
            ], 500);
        }
    }
}