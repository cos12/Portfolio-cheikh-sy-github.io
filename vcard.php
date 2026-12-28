<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$profile = load_profile();
$identity = $profile['identity'];

$escapeVcard = static function (string $value): string {
    return str_replace(['\\', ';', ',', "\r\n", "\n", "\r"], ['\\\\', '\;', '\,', '\n', '\n', '\n'], $value);
};

$lines = [
    'BEGIN:VCARD',
    'VERSION:3.0',
    'FN:' . $escapeVcard((string) $identity['full_name']),
    'N:' . $escapeVcard((string) $identity['last_name']) . ';' . $escapeVcard((string) $identity['first_name']) . ';;;',
    'TITLE:' . $escapeVcard((string) $identity['role_short']),
    'TEL;TYPE=CELL,VOICE:' . $escapeVcard((string) $identity['phone_href']),
    'EMAIL;TYPE=INTERNET,PREF:' . $escapeVcard((string) $identity['email']),
    'ADR;TYPE=WORK:;;;' . $escapeVcard((string) $identity['city']) . ';;;' . $escapeVcard((string) $identity['country']),
    'URL:' . $escapeVcard((string) $identity['linkedin_url']),
    'NOTE:' . $escapeVcard((string) $identity['summary_short']),
    'END:VCARD',
];

$payload = implode("\r\n", $lines) . "\r\n";

header('Content-Type: text/vcard; charset=UTF-8');
header('Content-Disposition: attachment; filename="cheikh-oumar-sy.vcf"');
header('Content-Length: ' . strlen($payload));
header('X-Content-Type-Options: nosniff');

echo $payload;
