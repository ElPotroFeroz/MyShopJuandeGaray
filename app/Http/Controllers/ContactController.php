<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function index(): View
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     */
    public function send(Request $request)
    {
        // Validar los datos del formulario
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        

        // Por ahora, redirigimos con un mensaje de éxito
        return redirect()->route('contact')
                         ->with('success', '¡Mensaje enviado correctamente! Te responderemos pronto.');
    }
}
