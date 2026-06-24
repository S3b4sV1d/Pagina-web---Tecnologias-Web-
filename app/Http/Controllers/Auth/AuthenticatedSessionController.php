<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Muestra la vista de inicio de sesión.
     */
    public function create(): View
    {
        return view('pages.login');
    }

    /**
     * Maneja una solicitud de autenticación entrante.
     * Valida credenciales, regenera la sesión y redirige según el rol.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if (Auth::user()->rol_id == 1) {
            return redirect()->intended('/admin-panel')->with('success', '¡Bienvenido de nuevo, Administrador!');
        }
        if (Auth::user()->rol_id == 3) {
            return redirect()->intended('/cajero/dashboard')
                ->with('success', '¡Bienvenido de nuevo, Cajero!');
        }
        return redirect()->intended('/')->with('success', '¡Bienvenido de nuevo!');
    }

    /**
     * Cierra la sesión del usuario autenticado.
     * Invalida la sesión actual y refresca el token CSRF por seguridad.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
