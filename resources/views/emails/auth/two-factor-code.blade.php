<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Código de acceso a Invest</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f5f6f8; font-family: Arial, Helvetica, sans-serif; color: #1f2328;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f5f6f8; margin: 0; padding: 40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td align="center" style="padding: 8px 0 28px;">
                            <img src="{{ $logoUrl }}" width="180" alt="Invest" style="display: block; max-width: 180px; height: auto;">
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #ffffff; border-radius: 12px; padding: 40px 36px; box-shadow: 0 10px 30px rgba(31, 35, 40, 0.06);">
                            <h1 style="margin: 0 0 16px; font-size: 24px; line-height: 1.3; font-weight: 700; color: #1f2328;">
                                Hola {{ $userName }}
                            </h1>

                            <p style="margin: 0 0 24px; font-size: 16px; line-height: 1.6; color: #4b5563;">
                                Usa este código para completar tu inicio de sesión en el panel administrativo de Invest.
                            </p>

                            <div style="margin: 0 0 24px; padding: 18px 20px; border-radius: 10px; background-color: #fff1ee; border: 1px solid #ffd4cc; text-align: center;">
                                <span style="display: block; font-size: 28px; line-height: 1.2; letter-spacing: 6px; font-weight: 700; color: #f65a46;">
                                    {{ $code }}
                                </span>
                            </div>

                            <p style="margin: 0; font-size: 15px; line-height: 1.6; color: #6b7280;">
                                El código vence en 10 minutos. Si no solicitaste este acceso, puedes ignorar este correo.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 24px 16px 0;">
                            <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #9ca3af;">
                                © {{ now()->year }} Invest. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
