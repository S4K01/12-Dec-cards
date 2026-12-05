<?php
declare(strict_types=1);

namespace App\Mail;

/**
 * Zero-Dependency Native PHP 8.2+ RFC-5321 SMTP Client.
 * Supports Plain SMTP (Mailpit), STARTTLS (port 587), SMTPS SSL (port 465),
 * AUTH LOGIN, AUTH PLAIN, full transcript capture, and configurable timeouts.
 */
final class SmtpTransport
{
    private int $timeoutSeconds;

    public function __construct(int $timeoutSeconds = 15)
    {
        $this->timeoutSeconds = max(5, $timeoutSeconds);
    }

    public function send(array $settings, array $mimeMessage): array
    {
        $host = trim((string) ($settings['host'] ?? 'mailpit'));
        $port = (int) ($settings['port'] ?? 1025);
        $encryption = strtolower(trim((string) ($settings['encryption'] ?? 'none')));
        $username = trim((string) ($settings['username'] ?? ''));
        $password = (string) ($settings['password'] ?? '');

        $transcript = [];
        $scheme = $encryption === 'ssl' ? 'ssl://' : 'tcp://';
        $remote = $scheme . $host . ':' . $port;

        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer'       => $encryption !== 'none',
                'verify_peer_name'  => $encryption !== 'none',
                'allow_self_signed' => true,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client($remote, $errno, $errstr, $this->timeoutSeconds, STREAM_CLIENT_CONNECT, $ctx);
        if (!is_resource($socket)) {
            return [
                'ok'         => false,
                'code'       => 'CONN_ERR_' . $errno,
                'message'    => "SMTP connection failed to {$remote}: {$errstr}",
                'transcript' => $transcript,
            ];
        }

        stream_set_timeout($socket, $this->timeoutSeconds);

        try {
            $this->expect($socket, [220], $transcript);
            $ehloHost = preg_replace('/[^a-zA-Z0-9.\-]/', '', (string) ($_SERVER['SERVER_NAME'] ?? 'dec12.local')) ?: 'dec12.local';
            $ehloResp = $this->command($socket, 'EHLO ' . $ehloHost, [250], $transcript);

            if ($encryption === 'tls') {
                $this->command($socket, 'STARTTLS', [220], $transcript);
                $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                if ($cryptoOk !== true) {
                    throw new \RuntimeException('Unable to negotiate STARTTLS cryptographic stream.');
                }
                $ehloResp = $this->command($socket, 'EHLO ' . $ehloHost, [250], $transcript);
            }

            if ($username !== '' && $password !== '') {
                $supportsPlain = str_contains(strtoupper($ehloResp), 'PLAIN');
                if ($supportsPlain) {
                    $authStr = base64_encode("\0" . $username . "\0" . $password);
                    $this->command($socket, 'AUTH PLAIN ' . $authStr, [235], $transcript, true);
                } else {
                    $this->command($socket, 'AUTH LOGIN', [334], $transcript);
                    $this->command($socket, base64_encode($username), [334], $transcript);
                    $this->command($socket, base64_encode($password), [235], $transcript, true);
                }
            }

            $this->command($socket, 'MAIL FROM:<' . $mimeMessage['from_email'] . '>', [250], $transcript);
            $this->command($socket, 'RCPT TO:<' . $mimeMessage['to_email'] . '>', [250, 251], $transcript);
            $this->command($socket, 'DATA', [354], $transcript);

            $payload = $mimeMessage['dot_stuffed'] . "\r\n.\r\n";
            $this->writeAll($socket, $payload);
            $transcript[] = 'C: <MIME DATA ' . strlen($payload) . ' bytes>';
            $finalResp = $this->expect($socket, [250], $transcript);

            $this->command($socket, 'QUIT', [221, 250], $transcript);
            fclose($socket);

            return [
                'ok'         => true,
                'code'       => '250',
                'message'    => trim($finalResp),
                'transcript' => $transcript,
            ];
        } catch (\Throwable $e) {
            @fclose($socket);
            return [
                'ok'         => false,
                'code'       => 'SMTP_ERR',
                'message'    => $e->getMessage(),
                'transcript' => $transcript,
            ];
        }
    }

    private function command($socket, string $cmd, array $expectedCodes, array &$transcript, bool $redactLog = false): string
    {
        $transcript[] = 'C: ' . ($redactLog ? '[REDACTED AUTH]' : $cmd);
        $this->writeAll($socket, $cmd . "\r\n");
        return $this->expect($socket, $expectedCodes, $transcript);
    }

    private function writeAll($socket, string $data): void
    {
        $len = strlen($data);
        $written = 0;
        while ($written < $len) {
            $bytes = @fwrite($socket, substr($data, $written));
            if ($bytes === false || $bytes === 0) {
                throw new \RuntimeException('SMTP socket write failed.');
            }
            $written += $bytes;
        }
    }

    private function expect($socket, array $expectedCodes, array &$transcript): string
    {
        $response = '';
        $code = 0;
        while (($line = @fgets($socket, 2048)) !== false) {
            $response .= $line;
            if (preg_match('/^(\d{3})([ -])/', $line, $m) === 1) {
                $code = (int) $m[1];
                if ($m[2] === ' ') {
                    break;
                }
            } else {
                break;
            }
        }
        $transcript[] = 'S: ' . trim($response);
        if (!in_array($code, $expectedCodes, true)) {
            throw new \RuntimeException("Unexpected SMTP reply ({$code}): " . trim($response));
        }
        return $response;
    }
}
