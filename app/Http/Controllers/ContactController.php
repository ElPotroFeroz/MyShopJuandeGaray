<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $throttleKey = 'contact-form:' . $request->ip();
        $maxAttempts = 3;
        $decayMinutes = 60;

        // Log para depuración
        Log::info('INTENTO CONTACTO', [
            'ip' => $request->ip(),
            'intentos' => Cache::get($throttleKey, 0),
        ]);

        try {
            // Rate limiting
            if (Cache::get($throttleKey, 0) >= $maxAttempts) {
                return redirect()->route('contact')
                    ->withErrors("Demasiados intentos. Intenta en $decayMinutes minutos.");
            }

            // Validación y limpieza
            $validated = $request->validate([
                'name' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\.áéíóúÁÉÍÓÚ]+$/',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\.áéíóúÁÉÍÓÚ]+$/',
                'message' => 'required|string|min:10|max:5000',
            ]);

            $validated['name'] = strip_tags($validated['name']);
            $validated['subject'] = strip_tags($validated['subject']);
            $validated['message'] = strip_tags($validated['message']);

            // Enviar email
            Mail::to('elchulomas97@gmail.com')->send(new ContactMail($validated));

            // Incrementar contador
            Cache::put(
                $throttleKey,
                Cache::get($throttleKey, 0) + 1,
                now()->addMinutes($decayMinutes)
            );

        } catch (\Throwable $e) { // Captura cualquier error, incluso de Blade
            Log::error('Error enviando contacto', ['error' => $e->getMessage()]);
            return redirect()->route('contact')
                ->withErrors('Error al enviar el email. Intenta más tarde.');
        }

        return redirect()->route('contact')
                         ->with('success', '¡Mensaje enviado correctamente! Te responderemos pronto.');
    }
}

