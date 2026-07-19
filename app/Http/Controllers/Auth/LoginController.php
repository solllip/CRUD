<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\LoginTwoFactorCode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Gestiona el acceso al panel administrativo de Invest.
 *
 * El flujo no inicia sesión inmediatamente después de validar correo y
 * contraseña. Primero crea un desafío de doble factor, envía un código
 * al correo del usuario y mantiene en sesión temporal el usuario pendiente.
 */
class LoginController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLoginForm(): View
    {
        return view('admin.auth.login');
    }

    /**
     * Autentica al usuario administrador.
     *
     * Si las credenciales son correctas, genera y envía el código de doble
     * factor. La sesión autenticada se abre hasta confirmar ese código.
     *
     * @param  Request  $request  Credenciales de acceso.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::validate($credentials)) {
            return back()->withErrors([
                'email' => 'Credenciales incorrectas',
            ])->withInput();
        }

        $user = User::where('email', $credentials['email'])->firstOrFail();

        $this->sendTwoFactorCode($user);

        $request->session()->regenerate();
        $request->session()->put('login.two_factor.user_id', $user->id);
        $request->session()->put('login.two_factor.remember', $request->boolean('remember'));

        return redirect()
            ->route('login.two-factor')
            ->with('status', 'Te enviamos un código de verificación a tu correo.');
    }

    /**
     * Muestra el formulario para validar el código enviado por correo.
     *
     * @param  Request  $request  Solicitud con la sesión temporal del desafío.
     */
    public function showTwoFactorForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('login.two_factor.user_id')) {
            return redirect()->route('login');
        }

        return view('admin.auth.two-factor');
    }

    /**
     * Confirma el código de doble factor e inicia sesión.
     *
     * @param  Request  $request  Solicitud con el código escrito por el usuario.
     */
    public function verifyTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:8'],
        ]);

        $user = $this->pendingTwoFactorUser($request);

        if (! $user || ! $this->validTwoFactorCode($user, $request->string('code')->upper()->toString())) {
            return back()->withErrors([
                'code' => 'El código es inválido o ya venció.',
            ]);
        }

        $remember = (bool) $request->session()->pull('login.two_factor.remember', false);
        $request->session()->forget('login.two_factor.user_id');

        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended('/adminSETY');
    }

    /**
     * Reenvía un código al usuario pendiente de validación.
     *
     * @param  Request  $request  Solicitud con el usuario pendiente en sesión.
     */
    public function resendTwoFactorCode(Request $request): RedirectResponse
    {
        $user = $this->pendingTwoFactorUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        $this->sendTwoFactorCode($user);

        return back()->with('status', 'Enviamos un nuevo código a tu correo.');
    }

    /**
     * Cierra sesión del usuario autenticado.
     *
     * @param  Request  $request  Sesión actual.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/adminSETY/login');
    }

    /**
     * Inicia el desafío de doble factor para un usuario ya identificado.
     *
     * Este método permite reutilizar el mismo flujo desde el inicio de sesión
     * tradicional y desde el callback de Google.
     *
     * @param  Request  $request  Solicitud que guardará la sesión temporal.
     * @param  User  $user  Usuario que debe confirmar el código enviado.
     * @param  bool  $remember  Indica si la sesión final debe recordarse.
     */
    public function startTwoFactorChallenge(Request $request, User $user, bool $remember = false): RedirectResponse
    {
        $this->sendTwoFactorCode($user);

        $request->session()->regenerate();
        $request->session()->put('login.two_factor.user_id', $user->id);
        $request->session()->put('login.two_factor.remember', $remember);

        return redirect()
            ->route('login.two-factor')
            ->with('status', 'Te enviamos un código de verificación a tu correo.');
    }

    /**
     * Genera, almacena y envía por correo el código temporal de doble factor.
     *
     * El código se guarda hasheado y vence después de 10 minutos.
     *
     * @param  User  $user  Usuario que recibirá el código.
     */
    private function sendTwoFactorCode(User $user): void
    {
        $code = Str::upper(Str::random(8));

        $user->forceFill([
            'two_factor_code' => Hash::make($code),
            'two_factor_expires_at' => now()->addMinutes(10),
        ])->save();

        $user->notify(new LoginTwoFactorCode($code));
    }

    /**
     * Obtiene el usuario asociado al desafío de doble factor pendiente.
     *
     * @param  Request  $request  Solicitud con los datos temporales de sesión.
     */
    private function pendingTwoFactorUser(Request $request): ?User
    {
        $userId = $request->session()->get('login.two_factor.user_id');

        return $userId ? User::find($userId) : null;
    }

    /**
     * Determina si el código recibido coincide con el hash vigente del usuario.
     *
     * @param  User  $user  Usuario dueño del desafío pendiente.
     * @param  string  $code  Código escrito por el usuario.
     */
    private function validTwoFactorCode(User $user, string $code): bool
    {
        return filled($user->two_factor_code)
            && $user->two_factor_expires_at
            && $user->two_factor_expires_at->isFuture()
            && Hash::check($code, $user->two_factor_code);
    }
}
