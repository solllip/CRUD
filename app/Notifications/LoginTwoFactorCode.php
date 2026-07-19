<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Envía el código temporal de doble factor para completar el inicio de sesión.
 */
class LoginTwoFactorCode extends Notification
{
    use Queueable;

    /**
     * Crea la notificación con el código en texto plano que recibirá el usuario.
     *
     * @param  string  $code  Código alfanumérico temporal.
     */
    public function __construct(
        private readonly string $code
    ) {
        //
    }

    /**
     * Define los canales usados por la notificación.
     *
     * @param  object  $notifiable  Usuario que recibirá el código.
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Construye el correo con el código de verificación y su vigencia.
     *
     * @param  object  $notifiable  Usuario destinatario del correo.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Código de acceso a Invest')
            ->view('emails.auth.two-factor-code', [
                'code' => $this->code,
                'logoUrl' => asset('assets/img/logos/logo-black.svg'),
                'userName' => $notifiable->name,
            ]);
    }
}
