<?php
declare(strict_types=1);

namespace App;

use App\Mail\HttpApiTransport;
use App\Mail\MimeBuilder;
use App\Mail\SmtpTransport;

/**
 * Simple Unified Mailer & Optional Meta WhatsApp Cloud API Sender.
 * Supports:
 * - Local Mailpit Sandbox (Docker :1025 -> UI :8026)
 * - Gmail SMTP with 16-char Google App Password (STARTTLS :587 or SSL :465)
 * - Brevo / Mailgun HTTPS API (Port 443, works even on free shared hosts)
 * - Optional Official Meta WhatsApp Business Cloud API
 */
final class SimpleMailer
{
    private MimeBuilder $mime;
    private SmtpTransport $smtp;
    private HttpApiTransport $http;

    public function __construct()
    {
        $this->mime = new MimeBuilder();
        $this->smtp = new SmtpTransport(20);
        $this->http = new HttpApiTransport(20);
    }

    public function sendEmail(array $settings, string $toEmail, string $subject, string $html, string $text, string $lang = 'ar'): array
    {
        $toEmail = trim($toEmail);
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'email' => $toEmail, 'message' => 'Invalid email address'];
        }

        $driver = (string) ($settings['driver'] ?? 'smtp');
        $fromEmail = trim((string) ($settings['from_address'] ?? 'invitations@example.test'));
        $fromName = $lang === 'ar'
            ? (string) ($settings['from_name_ar'] ?? 'لجنة العلاقات العامة 12/DEC')
            : (string) ($settings['from_name_en'] ?? '12/DEC PR Committee');

        if ($driver === 'brevo_api' || $driver === 'mailgun_api') {
            $res = $this->http->send($driver, $settings, [
                'from_email' => $fromEmail,
                'from_name'  => $fromName,
                'to_email'   => $toEmail,
                'to_name'    => '',
                'subject'    => $subject,
                'html'       => $html,
                'text'       => $text,
            ]);
            return [
                'ok'      => !empty($res['ok']),
                'email'   => $toEmail,
                'code'    => (string) ($res['code'] ?? ''),
                'message' => (string) ($res['message'] ?? ''),
            ];
        }

        $built = $this->mime->buildMessage([
            'from_email' => $fromEmail,
            'from_name'  => $fromName,
            'to_email'   => $toEmail,
            'to_name'    => '',
            'subject'    => $subject,
            'html'       => $html,
            'text'       => $text,
            'lang'       => $lang,
        ]);

        $res = $this->smtp->send($settings, $built);
        return [
            'ok'      => !empty($res['ok']),
            'email'   => $toEmail,
            'code'    => (string) ($res['code'] ?? ''),
            'message' => (string) ($res['message'] ?? ''),
        ];
    }

    /**
     * Optional Official Meta WhatsApp Cloud API Text Message Dispatch.
     * Requires a Meta Business Phone Number ID + Permanent Access Token.
     */
    public function sendWhatsAppMeta(array $metaSettings, string $phone, string $messageText, bool $useTemplate = false): array
    {
        $cleanPhone = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($cleanPhone) < 10) {
            return ['ok' => false, 'phone' => $phone, 'message' => 'Invalid phone number'];
        }
        $phoneId = trim((string) ($metaSettings['phone_number_id'] ?? ''));
        $token   = trim((string) ($metaSettings['access_token'] ?? ''));
        if ($phoneId === '' || $token === '') {
            return ['ok' => false, 'phone' => $cleanPhone, 'message' => 'Missing Meta Phone Number ID or Access Token'];
        }
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'phone' => $cleanPhone, 'message' => 'PHP cURL extension is required'];
        }

        $endpoint = 'https://graph.facebook.com/v20.0/' . rawurlencode($phoneId) . '/messages';
        if ($useTemplate) {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to'                => $cleanPhone,
                'type'              => 'template',
                'template'          => [
                    'name'     => (string) ($metaSettings['template_name'] ?? 'hello_world'),
                    'language' => ['code' => (string) ($metaSettings['template_lang'] ?? 'en_US')],
                ],
            ];
        } else {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to'                => $cleanPhone,
                'type'              => 'text',
                'text'              => [
                    'preview_url' => true,
                    'body'        => $messageText,
                ],
            ];
        }

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($resp === false) {
            return ['ok' => false, 'phone' => $cleanPhone, 'message' => $err];
        }
        return [
            'ok'      => $code >= 200 && $code < 300,
            'phone'   => $cleanPhone,
            'code'    => (string) $code,
            'message' => (string) $resp,
        ];
    }
}
