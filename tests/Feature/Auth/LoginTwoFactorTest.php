<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\LoginTwoFactorCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Pruebas de integración para el login con código de doble factor.
 */
class LoginTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que credenciales válidas envíen código sin abrir sesión todavía.
     */
    public function test_credenciales_validas_envian_codigo_sin_iniciar_sesion(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'admin@invest.test',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post('/adminSETY/login', [
            'email' => 'admin@invest.test',
            'password' => 'secret-password',
        ])->assertRedirect(route('login.two-factor'));

        $this->assertGuest();
        Notification::assertSentTo($user, LoginTwoFactorCode::class);
        $this->assertNotNull($user->fresh()->two_factor_code);
    }

    /**
     * Verifica que un código vigente complete el inicio de sesión.
     */
    public function test_codigo_de_doble_factor_valido_completa_el_login(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'two_factor_code' => Hash::make('ABC123DE'),
            'two_factor_expires_at' => now()->addMinutes(5),
        ])->save();

        $this
            ->withSession([
                'login.two_factor.user_id' => $user->id,
                'login.two_factor.remember' => false,
            ])
            ->post('/adminSETY/login/verificar', [
                'code' => 'abc123de',
            ])
            ->assertRedirect('/adminSETY');

        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->fresh()->two_factor_code);
    }

    /**
     * Verifica que no exista una ruta pública de registro en el panel.
     */
    public function test_ruta_publica_de_registro_no_esta_disponible(): void
    {
        $this->get('/adminSETY/register')->assertNotFound();
    }

    /**
     * Verifica que un usuario autenticado pueda crear usuarios desde el módulo.
     */
    public function test_usuario_autenticado_puede_crear_usuarios_del_panel(): void
    {
        $admin = User::factory()->create();

        $this
            ->actingAs($admin)
            ->post('/adminSETY/usuarios', [
                'name' => 'Nuevo Usuario',
                'email' => 'nuevo@invest.test',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'nuevo@invest.test',
        ]);
    }

    /**
     * Verifica que el correo de doble factor use marca Invest y no el layout de Laravel.
     */
    public function test_correo_de_doble_factor_usa_marca_invest(): void
    {
        $user = User::factory()->make([
            'name' => 'David',
        ]);

        $mail = (new LoginTwoFactorCode('CUVSHUS4'))->toMail($user);
        $html = $mail->render();

        $this->assertStringContainsString('Invest', $html);
        $this->assertStringContainsString('CUVSHUS4', $html);
        $this->assertStringNotContainsString('Laravel', $html);
        $this->assertStringNotContainsString('Regards', $html);
    }
}
