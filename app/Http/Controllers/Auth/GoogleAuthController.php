<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

/**
 * Gestiona el inicio de sesión con Google para usuarios existentes.
 *
 * Este controlador no registra usuarios nuevos. Solo permite continuar
 * cuando el correo devuelto por Google ya existe en el módulo interno
 * de usuarios de Invest.
 */
class GoogleAuthController extends Controller
{
    /**
     * Redirige al usuario hacia el consentimiento de Google.
     */
    public function redirect(): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return $this->configurationError();
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Procesa el retorno de Google y arranca el desafío de doble factor.
     *
     * @param  LoginController  $loginController  Controlador que centraliza el flujo 2FA.
     */
    public function callback(LoginController $loginController): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return $this->configurationError();
        }

        $googleUser = Socialite::driver('google')->user();
        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Este correo no tiene un usuario creado en Invest. Solicita el alta desde el módulo de usuarios.']);
        }

        $user->forceFill([
            'google_id' => $googleUser->getId(),
            'google_avatar_url' => $googleUser->getAvatar(),
            'email_verified_at' => $user->email_verified_at ?: now(),
        ])->save();

        return $loginController->startTwoFactorChallenge(request(), $user, true);
    }

    /**
     * Valida que las credenciales de OAuth de Google estén configuradas.
     */
    private function isGoogleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    /**
     * Devuelve al login con un mensaje claro cuando falta configuración.
     */
    private function configurationError(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['email' => 'Configura GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET y GOOGLE_REDIRECT_URI para activar Google login.']);
    }
}
