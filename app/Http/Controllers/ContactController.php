<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageMail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'asunto' => ['required', 'string', 'max:150'],
            'mensaje' => ['required', 'string', 'max:2000'],
            'terminos' => ['accepted'],
        ], [
            'nombre.required' => 'Por favor ingresa tu nombre.',
            'email.required' => 'Por favor ingresa tu correo.',
            'email.email' => 'Ingresa un correo válido.',
            'asunto.required' => 'Por favor ingresa un asunto.',
            'mensaje.required' => 'Por favor escribe tu mensaje.',
            'terminos.accepted' => 'Debes aceptar los términos y condiciones.',
        ]);

        Mail::to(config('mail.from.address'))->send(new ContactMessageMail($data));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => '¡Mensaje enviado correctamente! Nos pondremos en contacto pronto.'
            ]);
        }

        return back()->with('contact_success', '¡Mensaje enviado! Nos pondremos en contacto pronto.');
    }
}