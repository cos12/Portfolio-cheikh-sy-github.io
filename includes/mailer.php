<?php
declare(strict_types=1);

/**
 * Client SMTP minimaliste sans dépendance externe (compatible Gmail STARTTLS / SSL).
 */

if (!function_exists('load_mail_config')) {
    /**
     * Charge la configuration SMTP depuis config/mail.php (si présent).
     *
     * @return array<string, mixed>
     */
    function load_mail_config(): array
    {
        $configFile = dirname(__DIR__) . '/config/mail.php';
        if (!is_file($configFile)) {
            return ['enabled' => false];
        }

        /** @var mixed $config */
        $config = require $configFile;
        return is_array($config) ? $config : ['enabled' => false];
    }
}

if (!function_exists('smtp_encode_header')) {
    function smtp_encode_header(string $value): string
    {
        $clean = str_replace(["\r", "\n"], ' ', trim($value));
        if ($clean === '' || preg_match('/^[\x20-\x7E]*$/', $clean) === 1) {
            return $clean;
        }
        return '=?UTF-8?B?' . base64_encode($clean) . '?=';
    }
}

if (!function_exists('smtp_read_response')) {
    /**
     * Lit une réponse SMTP potentiellement multi-lignes.
     *
     * @param resource $socket
     */
    function smtp_read_response($socket): string
    {
        $response = '';
        while (!feof($socket)) {
            $line = fgets($socket, 515);
            if ($line === false) {
                break;
            }
            $response .= $line;
            // Format final d'une réponse SMTP : 3 chiffres suivis d'un espace
            if (preg_match('/^\d{3} /', $line) === 1) {
                break;
            }
        }
        return $response;
    }
}

if (!function_exists('smtp_expect')) {
    /**
     * Envoie une commande SMTP (optionnelle) et vérifie le code retour attendu.
     *
     * @param resource $socket
     * @param int[] $expectedCodes
     */
    function smtp_expect($socket, ?string $command, array $expectedCodes, string &$error, string $label): bool
    {
        if ($command !== null) {
            $written = @fwrite($socket, $command . "\r\n");
            if ($written === false) {
                $error = "Échec d'écriture SMTP ({$label}).";
                return false;
            }
        }

        $response = smtp_read_response($socket);
        $code = (int) substr(ltrim($response), 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            $firstLine = trim((string) strtok($response, "\r\n"));
            $error = "Réponse SMTP inattendue ({$label}) : {$firstLine}";
            return false;
        }
        return true;
    }
}

if (!function_exists('build_contact_email_html')) {
    /**
     * Génère une version HTML sobre du message reçu.
     *
     * @param array<string, string> $data
     */
    function build_contact_email_html(array $data): string
    {
        $esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $name = $esc($data['name']);
        $email = $esc($data['email']);
        $org = $esc($data['organization'] !== '' ? $data['organization'] : 'Non renseignée');
        $subject = $esc($data['subject']);
        $message = nl2br($esc($data['message']));
        $sentAt = $esc($data['sent_at']);

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Nouveau message — Portfolio</title></head>
<body style="margin:0;padding:24px;background:#F4F6FA;font-family:Arial,sans-serif;color:#1F2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#FFFFFF;border-radius:10px;overflow:hidden;border:1px solid #DCE3EC;">
    <tr>
      <td style="background:#0F223D;padding:20px 26px;color:#FFFFFF;">
        <p style="margin:0;font-size:11px;letter-spacing:0.08em;text-transform:uppercase;color:#D7A85C;font-weight:bold;">Portfolio · Nouveau message</p>
        <h1 style="margin:6px 0 0;font-size:18px;font-weight:700;color:#FFFFFF;">{$subject}</h1>
      </td>
    </tr>
    <tr>
      <td style="padding:24px 26px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="font-size:14px;border-bottom:1px solid #E5EAF1;margin-bottom:18px;">
          <tr><td style="width:130px;color:#64748B;font-weight:600;">Nom</td><td style="color:#0F223D;font-weight:700;">{$name}</td></tr>
          <tr><td style="color:#64748B;font-weight:600;">E-mail</td><td><a href="mailto:{$email}" style="color:#0F223D;">{$email}</a></td></tr>
          <tr><td style="color:#64748B;font-weight:600;">Organisation</td><td>{$org}</td></tr>
          <tr><td style="color:#64748B;font-weight:600;">Date (UTC)</td><td>{$sentAt}</td></tr>
        </table>
        <p style="margin:0 0 8px;font-size:12px;text-transform:uppercase;letter-spacing:0.05em;color:#64748B;font-weight:700;">Message</p>
        <div style="font-size:14.5px;line-height:1.65;color:#1F2937;background:#F8FAFC;border:1px solid #E5EAF1;border-radius:8px;padding:16px;">{$message}</div>
      </td>
    </tr>
    <tr>
      <td style="padding:14px 26px;background:#F8FAFC;border-top:1px solid #E5EAF1;font-size:12px;color:#64748B;">
        Répondez directement à cet e-mail pour écrire à {$name} ({$email}).
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
    }
}

if (!function_exists('send_gmail_smtp')) {
    /**
     * Envoie un e-mail via SMTP authentifié (Gmail STARTTLS / SSL).
     *
     * @param array<string, mixed> $config
     * @param array{name:string,email:string,organization:string,subject:string,message:string} $payload
     * @return array{ok:bool,skipped?:bool,error:string}
     */
    function send_gmail_smtp(array $config, array $payload): array
    {
        if (empty($config['enabled'])) {
            return ['ok' => false, 'skipped' => true, 'error' => 'Envoi SMTP désactivé.'];
        }

        $host = trim((string) ($config['host'] ?? 'smtp.gmail.com'));
        $port = (int) ($config['port'] ?? 587);
        $encryption = strtolower(trim((string) ($config['encryption'] ?? 'tls')));
        $username = trim((string) ($config['username'] ?? ''));
        // Autorise le mot de passe d'application saisi avec espaces (ex: "abcd efgh ijkl mnop")
        $password = str_replace(' ', '', (string) ($config['password'] ?? ''));
        $fromEmail = trim((string) ($config['from_email'] ?? $username));
        $fromName = trim((string) ($config['from_name'] ?? 'Portfolio'));
        $toEmail = trim((string) ($config['to_email'] ?? $username));
        $subjectPrefix = trim((string) ($config['subject_prefix'] ?? '[Portfolio]'));
        $timeout = max(5, (int) ($config['timeout'] ?? 15));

        if ($password === '') {
            return ['ok' => false, 'skipped' => true, 'error' => 'Mot de passe d\'application Gmail non renseigné dans config/mail.php.'];
        }

        if ($host === '' || $port <= 0 || filter_var($username, FILTER_VALIDATE_EMAIL) === false || filter_var($toEmail, FILTER_VALIDATE_EMAIL) === false) {
            return ['ok' => false, 'error' => 'Configuration SMTP invalide dans config/mail.php.'];
        }

        if (!extension_loaded('openssl') && in_array($encryption, ['tls', 'ssl'], true)) {
            return ['ok' => false, 'error' => 'Extension PHP OpenSSL requise pour Gmail SMTP.'];
        }

        $transport = $encryption === 'ssl' ? "ssl://{$host}:{$port}" : "tcp://{$host}:{$port}";
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client($transport, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
        if (!is_resource($socket)) {
            return ['ok' => false, 'error' => "Connexion SMTP impossible ({$errno}) : {$errstr}"];
        }

        stream_set_timeout($socket, $timeout);
        $error = '';
        $serverName = preg_replace('/[^a-zA-Z0-9.-]/', '', (string) ($_SERVER['SERVER_NAME'] ?? 'localhost')) ?: 'localhost';

        $close = static function () use ($socket): void {
            if (is_resource($socket)) {
                @fclose($socket);
            }
        };

        try {
            if (!smtp_expect($socket, null, [220], $error, 'BANNER')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if (!smtp_expect($socket, "EHLO {$serverName}", [250], $error, 'EHLO')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if ($encryption === 'tls') {
                if (!smtp_expect($socket, 'STARTTLS', [220], $error, 'STARTTLS')) {
                    $close();
                    return ['ok' => false, 'error' => $error];
                }

                $cryptoMethod = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
                if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                    $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
                }

                if (@stream_socket_enable_crypto($socket, true, $cryptoMethod) !== true) {
                    $close();
                    return ['ok' => false, 'error' => 'Échec de négociation TLS avec Gmail SMTP.'];
                }

                if (!smtp_expect($socket, "EHLO {$serverName}", [250], $error, 'EHLO après TLS')) {
                    $close();
                    return ['ok' => false, 'error' => $error];
                }
            }

            if (!smtp_expect($socket, 'AUTH LOGIN', [334], $error, 'AUTH LOGIN')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if (!smtp_expect($socket, base64_encode($username), [334], $error, 'SMTP USERNAME')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if (!smtp_expect($socket, base64_encode($password), [235], $error, 'SMTP PASSWORD')) {
                $close();
                return ['ok' => false, 'error' => 'Authentification Gmail refusée. Vérifiez votre mot de passe d\'application (16 caractères).'];
            }

            $envelopeFrom = str_replace(["\r", "\n", '<', '>'], '', $fromEmail);
            $envelopeTo = str_replace(["\r", "\n", '<', '>'], '', $toEmail);
            $replyEmail = str_replace(["\r", "\n", '<', '>'], '', $payload['email']);

            if (!smtp_expect($socket, "MAIL FROM:<{$envelopeFrom}>", [250], $error, 'MAIL FROM')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if (!smtp_expect($socket, "RCPT TO:<{$envelopeTo}>", [250, 251], $error, 'RCPT TO')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            if (!smtp_expect($socket, 'DATA', [354], $error, 'DATA')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            $boundary = 'bnd_' . bin2hex(random_bytes(12));
            $sentAt = gmdate('Y-m-d H:i:s');
            $subjectLine = trim($subjectPrefix . ' ' . $payload['subject'] . ' — ' . $payload['name']);

            $plainBody = implode("\r\n", [
                'Nouveau message reçu depuis votre portfolio :',
                '',
                'Nom          : ' . $payload['name'],
                'E-mail       : ' . $payload['email'],
                'Organisation : ' . ($payload['organization'] !== '' ? $payload['organization'] : 'Non renseignée'),
                'Objet        : ' . $payload['subject'],
                'Date (UTC)   : ' . $sentAt,
                '',
                'Message :',
                preg_replace('/\r\n|\r|\n/', "\r\n", $payload['message']) ?: '',
            ]);

            $htmlBody = build_contact_email_html([
                'name' => $payload['name'],
                'email' => $payload['email'],
                'organization' => $payload['organization'],
                'subject' => $payload['subject'],
                'message' => $payload['message'],
                'sent_at' => $sentAt,
            ]);

            $headers = [
                'Date: ' . date(DATE_RFC2822),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $serverName . '>',
                'From: ' . smtp_encode_header($fromName) . " <{$envelopeFrom}>",
                'To: <' . $envelopeTo . '>',
                'Reply-To: ' . smtp_encode_header($payload['name']) . " <{$replyEmail}>",
                'Subject: ' . smtp_encode_header($subjectLine),
                'MIME-Version: 1.0',
                'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            ];

            $mimeBody = implode("\r\n", [
                "--{$boundary}",
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
                '',
                chunk_split(base64_encode($plainBody), 76, "\r\n"),
                "--{$boundary}",
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
                '',
                chunk_split(base64_encode($htmlBody), 76, "\r\n"),
                "--{$boundary}--",
            ]);

            $rawMessage = implode("\r\n", $headers) . "\r\n\r\n" . $mimeBody;
            // Transparence des points (RFC 5321 §4.5.2)
            $safeData = preg_replace('/^\./m', '..', $rawMessage) ?? $rawMessage;

            if (!smtp_expect($socket, $safeData . "\r\n.", [250], $error, 'SEND BODY')) {
                $close();
                return ['ok' => false, 'error' => $error];
            }

            @fwrite($socket, "QUIT\r\n");
            $close();

            return ['ok' => true, 'error' => ''];
        } catch (\Throwable $e) {
            $close();
            return ['ok' => false, 'error' => 'Erreur interne lors de l\'envoi SMTP : ' . $e->getMessage()];
        }
    }
}
