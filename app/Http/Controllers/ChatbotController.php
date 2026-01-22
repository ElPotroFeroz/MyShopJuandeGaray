<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    /**
     * Obtener o crear thread para el usuario usando sesión
     */
    private function getOrCreateThread(string $apiKey): string
    {
        $threadId = session('chatbot.thread_id');
        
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
            session(['chatbot.thread_id' => $threadId]);
        }

        return $threadId;
    }

    /**
     * Guardar mensaje en la sesión (limitado a últimos 10 mensajes)
     */
    private function saveMessage(string $role, string $content): void
    {
        $messages = collect(session('chatbot.messages', []))
            ->push([
                'role' => $role,
                'content' => $content,
                'timestamp' => now()->toIso8601String(),
            ])
            ->take(-10) // Limitar a últimos 10 mensajes
            ->values()
            ->toArray();

        session(['chatbot.messages' => $messages]);
    }

    /**
     * Obtener historial de mensajes desde la sesión
     */
    public function getHistory(Request $request): JsonResponse
    {
        try {
            $messages = session('chatbot.messages', []);

            return response()->json([
                'history' => $messages,
            ]);
        } catch (\Exception $e) {
            Log::error("Error al obtener historial: " . $e->getMessage());
            
            // Si falla la sesión, devolver vacío pero indicar el error
            return response()->json([
                'history' => [],
                'error' => 'No se pudo cargar el historial',
            ], 200); // 200 porque el frontend puede manejar un array vacío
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
        $apiKey = env('OPENAI_API_KEY');
        $assistantId = env('OPENAI_ASSISTANT_ID', 'asst_ozdq1Zke9NH89mIojWlU1F84');

        // Verificar que la API key esté configurada
        if (!$apiKey) {
            Log::error("OPENAI_API_KEY no está configurada en .env");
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
            $maxAttempts = 12;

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
            $reply = $latestMessage['content'][0]['text']['value'] ?? 'Lo siento, no pude generar una respuesta.';

            // Guardar respuesta del asistente en la sesión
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
