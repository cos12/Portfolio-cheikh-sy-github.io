<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/mailer.php';

start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$profile = load_profile();
$config = $profile['config'];

$redirectBack = static function (string $status, string $message, array $errors = [], array $old = []): void {
    $_SESSION['contact_flash'] = [
        'status' => $status,
        'message' => $message,
        'errors' => $errors,
        'old' => $old,
    ];
    header('Location: index.php#contact');
    exit;
};

// Protection anti-CSRF
$submittedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null;
if (!verify_csrf_token($submittedToken)) {
    $redirectBack('error', 'La session du formulaire a expiré. Veuillez réessayer.');
}

// Honeypot anti-spam
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    $redirectBack('success', 'Merci, votre message a bien été transmis.');
}

// Limitation simple de fréquence (10 secondes entre deux envois)
$now = time();
$lastSubmit = (int) ($_SESSION['last_contact_submit'] ?? 0);
if ($lastSubmit > 0 && ($now - $lastSubmit) < 10) {
    $redirectBack('error', 'Veuillez patienter quelques secondes avant d\'envoyer un nouveau message.');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$organization = trim((string) ($_POST['organization'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$allowedSubjects = [
    'Passation de marchés',
    'Digitalisation & Archivage',
    'IT & Cybersécurité',
    'Opportunité professionnelle',
    'Autre demande',
];

$old = [
    'name' => $name,
    'email' => $email,
    'organization' => $organization,
    'subject' => $subject,
    'message' => $message,
];

$errors = [];

$strLen = static function (string $text): int {
    return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
};

if ($name === '' || $strLen($name) < 2) {
    $errors['name'] = 'Veuillez saisir votre nom complet (au moins 2 caractères).';
} elseif ($strLen($name) > 100) {
    $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
}

if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
}

if ($subject === '' || !in_array($subject, $allowedSubjects, true)) {
    $errors['subject'] = 'Veuillez sélectionner un objet valide.';
}

if ($message === '' || $strLen($message) < 15) {
    $errors['message'] = 'Veuillez détailler votre message (au moins 15 caractères).';
} elseif ($strLen($message) > 3000) {
    $errors['message'] = 'Le message ne doit pas dépasser 3000 caractères.';
}

if ($errors !== []) {
    $redirectBack('error', 'Merci de corriger les champs signalés ci-dessous.', $errors, $old);
}

// Sauvegarde locale sécurisée en JSON Lines dans storage/ (filet de sécurité)
$storageDir = __DIR__ . '/storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}

$entry = [
    'id' => bin2hex(random_bytes(8)),
    'created_at' => gmdate('c'),
    'name' => $name,
    'email' => $email,
    'organization' => $organization,
    'subject' => $subject,
    'message' => $message,
];

$saved = false;
$logFile = $storageDir . '/messages.jsonl';
$encoded = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($encoded !== false) {
    $saved = @file_put_contents($logFile, $encoded . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

// Envoi via Gmail SMTP (configuré dans config/mail.php)
$mailConfig = load_mail_config();
$mailResult = send_gmail_smtp($mailConfig, [
    'name' => $name,
    'email' => $email,
    'organization' => $organization,
    'subject' => $subject,
    'message' => $message,
]);
$mailSent = !empty($mailResult['ok']);

if (!$mailSent && empty($mailResult['skipped']) && !empty($mailResult['error'])) {
    $logLine = '[' . gmdate('c') . '] ' . (string) $mailResult['error'] . PHP_EOL;
    @file_put_contents($storageDir . '/mail.log', $logLine, FILE_APPEND | LOCK_EX);
}

if (!$saved && !$mailSent) {
    $redirectBack(
        'error',
        'Impossible d\'envoyer le message pour le moment. Merci de me contacter directement à ' . (string) $config['recipient_email'] . '.',
        [],
        $old
    );
}

$_SESSION['last_contact_submit'] = $now;
// Renouvellement du jeton CSRF après un envoi réussi
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$successText = $mailSent
    ? 'Merci ' . $name . ', votre message a bien été envoyé ! Je vous répondrai dans les meilleurs délais.'
    : 'Merci ' . $name . ', votre message a bien été enregistré. Je vous répondrai dans les meilleurs délais.';

$redirectBack('success', $successText);
