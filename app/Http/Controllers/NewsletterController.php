<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterWelcomeMail;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:newsletter_subscribers,email'],
        ], [
            'email.required' => 'Por favor ingresa tu correo.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está suscrito.',
        ]);

        NewsletterSubscriber::create([
            'email' => $request->email,
        ]);

        Mail::to($request->email)->send(new NewsletterWelcomeMail());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => '¡Gracias por suscribirte! Revisa tu correo de bienvenida.'
            ]);
        }
        return back()->with('newsletter_success', '¡Gracias por suscribirte! Revisa tu correo de bienvenida.');
    }
}