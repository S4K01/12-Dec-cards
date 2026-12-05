<?php
declare(strict_types=1);

namespace App\Mail;

/**
 * Zero-Dependency Native PHP cURL HTTPS Port-443 API Transport.
 * Essential for free/shared hosts (e.g., InfinityFree) that block outbound SMTP ports 25/465/587.
 * Supports Brevo Transactional API v3 and Mailgun Messages API v3.
 */
final class HttpApiTransport
{
    private int $timeoutSeconds;

    public function __construct(int $timeoutSeconds = 15)
    {
        $this->timeoutSeconds = max(5, $timeoutSeconds);
    }

    public function send(string $driver, array $settings, array $mailPayload): array
    {
        if (!function_exists('curl_init')) {
            return [
                'ok'      => false,
                'code'    => 'NO_CURL',
                'message' => 'PHP cURL extension is required for HTTPS API mail delivery.',
            ];
        }

        if ($driver === 'brevo_api') {
            return $this->sendViaBrevo($settings, $mailPayload);
        }
        if ($driver === 'mailgun_api') {
            return $this->sendViaMailgun($settings, $mailPayload);
        }

        return [
            'ok'      => false,
            'code'    => 'UNSUPPORTED_DRIVER',
            'message' => 'Unsupported HTTPS mail driver: ' . $driver,
        ];
    }

    private function sendViaBrevo(array $settings, array $mailPayload): array
    {
        $endpoint = trim((string) ($settings['host'] ?? ''));
        if ($endpoint === '' || !str_starts_with($endpoint, 'https://')) {
            $endpoint = 'https://api.brevo.com/v3/smtp/email';
        }
        $apiKey = trim((string) ($settings['password'] ?? ''));
        if ($apiKey === '') {
            return ['ok' => false, 'code' => 'MISSING_KEY', 'message' => 'Brevo API key is empty.'];
        }

        $body = json_encode([
            'sender' => [
                'name'  => (string) $mailPayload['from_name'],
                'email' => (string) $mailPayload['from_email'],
            ],
            'to' => [[
                'email' => (string) $mailPayload['to_email'],
                'name'  => (string) ($mailPayload['to_name'] ?: $mailPayload['to_email']),
            ]],
            'subject'     => (string) $mailPayload['subject'],
            'htmlContent' => (string) $mailPayload['html'],
            'textContent' => (string) $mailPayload['text'],
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeoutSeconds,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'content-type: application/json',
                'api-key: ' . $apiKey,
            ],
        ]);
        $resp = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($resp === false) {
            return ['ok' => false, 'code' => 'CURL_ERR', 'message' => $err];
        }
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'code' => (string) $httpCode, 'message' => (string) $resp];
        }
        return ['ok' => false, 'code' => (string) $httpCode, 'message' => (string) $resp];
    }

    private function sendViaMailgun(array $settings, array $mailPayload): array
    {
        $domainOrUrl = trim((string) ($settings['host'] ?? ''));
        $apiKey = trim((string) ($settings['password'] ?? ''));
        if ($domainOrUrl === '' || $apiKey === '') {
            return ['ok' => false, 'code' => 'MISSING_CONFIG', 'message' => 'Mailgun domain/endpoint or API key is missing.'];
        }

        $endpoint = str_starts_with($domainOrUrl, 'https://')
            ? rtrim($domainOrUrl, '/') . (str_ends_with($domainOrUrl, '/messages') ? '' : '/messages')
            : 'https://api.mailgun.net/v3/' . ltrim($domainOrUrl, '/') . '/messages';

        $fromHeader = sprintf('%s <%s>', (string) $mailPayload['from_name'], (string) $mailPayload['from_email']);
        $toHeader = trim((string) ($mailPayload['to_name'] ?? '')) !== ''
            ? sprintf('%s <%s>', (string) $mailPayload['to_name'], (string) $mailPayload['to_email'])
            : (string) $mailPayload['to_email'];

        $fields = http_build_query([
            'from'    => $fromHeader,
            'to'      => $toHeader,
            'subject' => (string) $mailPayload['subject'],
            'text'    => (string) $mailPayload['text'],
            'html'    => (string) $mailPayload['html'],
        ]);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeoutSeconds,
            CURLOPT_USERPWD        => 'api:' . $apiKey,
            CURLOPT_POSTFIELDS     => $fields,
        ]);
        $resp = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($resp === false) {
            return ['ok' => false, 'code' => 'CURL_ERR', 'message' => $err];
        }
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'code' => (string) $httpCode, 'message' => (string) $resp];
        }
        return ['ok' => false, 'code' => (string) $httpCode, 'message' => (string) $resp];
    }
}
