<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario para editar el perfil del usuario.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Actualiza la información del perfil del usuario.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Actualiza perfil desde AJAX / fetch.
     */
    public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'telefono' => 'nullable|string|max:20',
        'dni' => 'nullable|string|max:20',
        'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $user = $request->user();

    $user->name = $request->name;
    $user->telefono = $request->telefono;
    $user->dni = $request->dni;

    if ($request->hasFile('avatar')) {
        $avatar = $request->file('avatar');

        if (!$avatar->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'El archivo no es válido.',
            ], 422);
        }

        // Crear carpeta public/avatars si no existe
        $destinationPath = public_path('avatars');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Borrar avatar anterior si era local
        if (
            $user->avatar &&
            !Str::startsWith($user->avatar, ['http://', 'https://'])
        ) {
            $oldPath = public_path($user->avatar);

            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Crear nombre único
        $filename = time() . '_' . uniqid() . '.' . $avatar->getClientOriginalExtension();

        // Mover físicamente a public/avatars
        $avatar->move($destinationPath, $filename);

        // Guardar en BD: avatars/archivo.jpg
        $user->avatar = 'avatars/' . $filename;
    }

    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Perfil actualizado correctamente',
        'avatar_url' => $user->avatar_url,
        'user' => [
            'name' => $user->name,
            'telefono' => $user->telefono,
            'dni' => $user->dni,
            'avatar' => $user->avatar,
        ],
    ]);
}
    /**
     * Elimina permanentemente la cuenta del usuario.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
