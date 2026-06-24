<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class FacebookController extends Controller
{
    public function redirect()
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
        $provider = Socialite::driver('facebook');

        return $provider
            ->setScopes([])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
            $provider = Socialite::driver('facebook');

            $facebookUser = $provider->stateless()->user();

            $facebookId = $facebookUser->getId();
            $facebookAvatar = $facebookUser->getAvatar();
            $email = $facebookUser->getEmail();

            if (!$email) {
                $email = 'facebook_' . $facebookId . '@facebook.local';
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $facebookUser->getName() ?? 'Usuario Facebook',
                    'email' => $email,
                    'facebook_id' => $facebookId,
                    'avatar' => $facebookAvatar,
                    'password' => Hash::make(Str::random(24)),
                    'rol_id' => 2,
                ]);
            } else {
                $user->facebook_id = $facebookId;

                /*
                 * Solo reemplaza el avatar si:
                 * - no tiene avatar
                 * - o todavía es una URL externa de Facebook/Google
                 *
                 * Si el usuario subió una imagen local como avatars/foto.jpg,
                 * no se reemplaza
                 */
                if (
                    !$user->avatar ||
                    Str::startsWith($user->avatar, ['http://', 'https://'])
                ) {
                    $user->avatar = $facebookAvatar;
                }

                $user->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors([
                    'facebook' => 'No se pudo iniciar sesión con Facebook: ' . $e->getMessage()
                ]);
        }
    }
}