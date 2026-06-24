<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        try {
            /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
            $provider = Socialite::driver('google');

            $googleUser = $provider->stateless()->user();

            $googleAvatar = $googleUser->getAvatar();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleAvatar,
                    'password' => Hash::make(Str::random(24)),
                    'rol_id' => 2,
                ]);
            } else {
                $user->google_id = $googleUser->getId();

                /*
                 * Si el usuario ya subió una foto manual,
                 * se guarda como avatars/archivo.jpg.
                 * En ese caso NO se reemplaza por la foto de Google.
                 */
                if (
                    !$user->avatar ||
                    Str::startsWith($user->avatar, ['http://', 'https://'])
                ) {
                    $user->avatar = $googleAvatar;
                }

                $user->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors([
                    'google' => 'No se pudo iniciar sesión con Google: ' .  get_class($e) . ' - '
                        . $e->getMessage()
                ]);
        }
    }
}