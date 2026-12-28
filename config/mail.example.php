<?php
declare(strict_types=1);

/**
 * Modèle de configuration SMTP Gmail.
 * Copiez ce fichier vers config/mail.php et renseignez votre mot de passe d'application Google.
 *
 * Guide rapide :
 * 1. Activez la validation en deux étapes : https://myaccount.google.com/security
 * 2. Créez un mot de passe d'application : https://myaccount.google.com/apppasswords
 * 3. Collez les 16 caractères (avec ou sans espaces) dans 'password' ci-dessous.
 */

return [
    'enabled' => true,
    'host' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
    'port' => (int) (getenv('SMTP_PORT') ?: 587),      // 587 (tls / STARTTLS) ou 465 (ssl)
    'encryption' => getenv('SMTP_SECURE') ?: 'tls',     // 'tls' ou 'ssl'
    'username' => getenv('SMTP_USER') ?: 'votre-adresse@gmail.com',
    'password' => getenv('SMTP_PASS') ?: '',            // Mot de passe d'application Google (16 caractères)
    'from_email' => getenv('MAIL_FROM') ?: 'votre-adresse@gmail.com',
    'from_name' => getenv('MAIL_FROM_NAME') ?: 'Portfolio — Cheikh Oumar Sy',
    'to_email' => getenv('MAIL_TO') ?: 'votre-adresse@gmail.com',
    'subject_prefix' => '[Portfolio]',
    'timeout' => 15,
];
