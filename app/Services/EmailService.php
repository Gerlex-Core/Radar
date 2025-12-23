<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\EmailVerification;

class EmailService
{
    /**
     * Enviar código de verificación usando el servicio disponible
     */
    public static function enviarCodigoVerificacion(User $user, EmailVerification $verification): bool
    {
        // Intentar con Resend primero (API gratuita con 100 emails/día)
        if (self::tieneResendConfigurado()) {
            return self::enviarConResend($user, $verification);
        }

        // Fallback: Logging (el frontend puede usar EmailJS)
        Log::info("Código de verificación para {$user->correo}: {$verification->codigo}");
        
        return true; // El código está disponible para el frontend
    }

    /**
     * Verificar si Resend está configurado
     */
    private static function tieneResendConfigurado(): bool
    {
        return !empty(config('services.resend.key'));
    }

    /**
     * Enviar email usando Resend API (gratuita)
     * https://resend.com - 100 emails/día gratis
     */
    private static function enviarConResend(User $user, EmailVerification $verification): bool
    {
        $apiKey = config('services.resend.key');
        $fromEmail = config('services.resend.from', 'verificacion@resend.dev');

        try {
            $response = Http::withToken($apiKey)
                ->timeout(10)
                ->post('https://api.resend.com/emails', [
                    'from' => $fromEmail,
                    'to' => [$user->correo],
                    'subject' => 'Código de Verificación - LIBRES',
                    'html' => self::getEmailHtml($user, $verification),
                ]);

            if ($response->successful()) {
                Log::info("Email de verificación enviado a {$user->correo} vía Resend");
                return true;
            }

            Log::warning("Error al enviar email vía Resend: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("Excepción al enviar email vía Resend: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener HTML del email de verificación
     */
    private static function getEmailHtml(User $user, EmailVerification $verification): string
    {
        $codigo = $verification->codigo;
        $nombre = $user->nombre;
        $minutos = 15;

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f9f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff;">
        <tr>
            <td style="padding: 40px 30px; text-align: center; background: linear-gradient(135deg, #2d8f4e 0%, #47b06b 100%);">
                <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 700;">LIBRES</h1>
                <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0; font-size: 14px;">Reportes Electorales</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 40px 30px;">
                <h2 style="color: #1a1a2e; margin: 0 0 15px; font-size: 22px;">¡Hola, {$nombre}!</h2>
                <p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin: 0 0 30px;">
                    Tu código de verificación es:
                </p>
                
                <div style="text-align: center; margin: 30px 0;">
                    <div style="display: inline-block; background: linear-gradient(135deg, #2d8f4e 0%, #47b06b 100%); color: #ffffff; font-size: 36px; font-weight: 700; letter-spacing: 8px; padding: 20px 40px; border-radius: 16px; font-family: monospace;">
                        {$codigo}
                    </div>
                </div>
                
                <p style="color: #718096; font-size: 14px; line-height: 1.6; margin: 30px 0 0; text-align: center;">
                    Este código expira en <strong>{$minutos} minutos</strong>.
                </p>
                
                <p style="color: #a0aec0; font-size: 13px; line-height: 1.5; margin: 20px 0 0; text-align: center;">
                    Si no solicitaste este código, puedes ignorar este mensaje.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px; background-color: #f7fafc; text-align: center; border-top: 1px solid #e2e8f0;">
                <p style="color: #a0aec0; font-size: 12px; margin: 0;">
                    © 2024 LIBRES - Plataforma de Reportes Electorales
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Obtener datos para EmailJS (fallback del frontend)
     */
    public static function getDatosParaEmailJS(User $user, EmailVerification $verification): array
    {
        return [
            'to_email' => $user->correo,
            'to_name' => $user->nombre,
            'codigo' => $verification->codigo,
            'expira_minutos' => 15,
        ];
    }
}
