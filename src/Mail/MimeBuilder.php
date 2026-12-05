<?php
declare(strict_types=1);

namespace App\Mail;

/**
 * RFC-Compliant Arabic UTF-8 MIME Message Builder.
 * - Encodes UTF-8 Arabic Subject, From, and To display names via =?UTF-8?B?...?=
 * - Generates clean multipart/alternative (text/plain + text/html) with Base64 transfer encoding
 * - Enforces CRLF (\r\n) line endings and SMTP dot-stuffing for DATA transmission
 */
final class MimeBuilder
{
    public function encodeHeaderUtf8(string $text): string
    {
        $clean = preg_replace('/[\r\n]+/', ' ', trim($text)) ?? '';
        if ($clean === '') {
            return '';
        }
        if (preg_match('/^[\x20-\x7E]+$/', $clean) === 1 && !str_contains($clean, '=?')) {
            return $clean;
        }
        // Split safely into UTF-8 chunks so encoded-words stay <= 75 chars
        $chunks = $this->splitUtf8Bytes($clean, 36);
        $encoded = [];
        foreach ($chunks as $chunk) {
            $encoded[] = '=?UTF-8?B?' . base64_encode($chunk) . '?=';
        }
        return implode("\r\n ", $encoded);
    }

    public function formatAddress(string $email, string $displayName = ''): string
    {
        $safeEmail = $this->sanitizeEmail($email);
        $name = trim($displayName);
        if ($name === '') {
            return '<' . $safeEmail . '>';
        }
        return $this->encodeHeaderUtf8($name) . ' <' . $safeEmail . '>';
    }

    public function buildMessage(array $params): array
    {
        $fromEmail = $this->sanitizeEmail((string) ($params['from_email'] ?? 'invitations@example.test'));
        $fromName = (string) ($params['from_name'] ?? '12/DEC PR Committee');
        $toEmail = $this->sanitizeEmail((string) ($params['to_email'] ?? ''));
        $toName = (string) ($params['to_name'] ?? '');
        $subject = (string) ($params['subject'] ?? '12/DEC Graduation Invitation');
        $htmlBody = (string) ($params['html'] ?? '');
        $textBody = (string) ($params['text'] ?? $this->htmlToPlainText($htmlBody));
        $lang = (string) ($params['lang'] ?? 'ar');

        $boundary = 'dec12_alt_' . bin2hex(random_bytes(12));
        $host = (string) (parse_url((string) ($params['app_url'] ?? 'http://localhost'), PHP_URL_HOST) ?: 'dec12.local');
        $messageId = sprintf('<%s.%s@%s>', bin2hex(random_bytes(8)), (string) time(), $host);

        $headers = [
            'Date: ' . gmdate('D, d M Y H:i:s +0000'),
            'From: ' . $this->formatAddress($fromEmail, $fromName),
            'To: ' . $this->formatAddress($toEmail, $toName),
            'Reply-To: ' . $this->formatAddress($fromEmail, $fromName),
            'Subject: ' . $this->encodeHeaderUtf8($subject),
            'Message-ID: ' . $messageId,
            'MIME-Version: 1.0',
            'Content-Language: ' . ($lang === 'ar' ? 'ar-EG' : 'en-US'),
            'X-Mailer: 12DEC-Graduation-Suite/1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        ];

        $parts = [
            '--' . $boundary,
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            rtrim(chunk_split(base64_encode($this->normalizeCrlf($textBody)), 76, "\r\n"), "\r\n"),
            '',
            '--' . $boundary,
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            rtrim(chunk_split(base64_encode($this->normalizeCrlf($htmlBody)), 76, "\r\n"), "\r\n"),
            '',
            '--' . $boundary . '--',
        ];

        $rawMessage = implode("\r\n", $headers) . "\r\n\r\n" . implode("\r\n", $parts) . "\r\n";

        return [
            'message_id'   => $messageId,
            'from_email'   => $fromEmail,
            'to_email'     => $toEmail,
            'raw_message'  => $rawMessage,
            'dot_stuffed'  => $this->dotStuff($rawMessage),
            'text_body'    => $textBody,
            'html_body'    => $htmlBody,
        ];
    }

    public function dotStuff(string $message): string
    {
        $normalized = $this->normalizeCrlf($message);
        return (string) preg_replace('/^\./m', '..', $normalized);
    }

    public function normalizeCrlf(string $input): string
    {
        return (string) preg_replace("/\r\n|\r|\n/", "\r\n", $input);
    }

    public function htmlToPlainText(string $html): string
    {
        $text = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html) ?? $html;
        $text = preg_replace('/<(br|\/p|\/div|\/tr|\/h[1-6]|\/li)\b[^>]*>/i', "\n", $text) ?? $text;
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;
        return trim($text);
    }

    private function sanitizeEmail(string $email): string
    {
        $clean = preg_replace('/[\r\n\s<>]/', '', trim($email)) ?? '';
        return $clean;
    }

    private function splitUtf8Bytes(string $str, int $maxBytes): array
    {
        $chunks = [];
        $current = '';
        $len = mb_strlen($str, 'UTF-8');
        for ($i = 0; $i < $len; $i++) {
            $char = mb_substr($str, $i, 1, 'UTF-8');
            if ($current !== '' && strlen($current . $char) > $maxBytes) {
                $chunks[] = $current;
                $current = $char;
            } else {
                $current .= $char;
            }
        }
        if ($current !== '') {
            $chunks[] = $current;
        }
        return $chunks;
    }
}
