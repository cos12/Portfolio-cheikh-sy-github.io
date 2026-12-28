<?php
declare(strict_types=1);

/** @var array<string, mixed> $profile */
/** @var array<string, mixed> $identity */
$identity = $profile['identity'];
$config = $profile['config'];
$pageTitle = $pageTitle ?? ($identity['full_name'] . ' — ' . $identity['role_short']);
$pageDescription = $pageDescription ?? $identity['summary_short'];
?>
<!DOCTYPE html>
<html lang="<?= e($config['lang']) ?>" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e($identity['full_name']) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="profile">
    <meta property="og:locale" content="<?= e($config['locale']) ?>">
    <meta name="theme-color" content="#0F223D">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230F223D'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' font-family='Arial,sans-serif' font-weight='700' font-size='26' fill='%23D4A55A'%3ECS%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('portfolio-theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="stylesheet" href="assets/css/style.css">

    <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $identity['full_name'],
            'jobTitle' => $identity['headline'],
            'email' => 'mailto:' . $identity['email'],
            'telephone' => $identity['phone_href'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $identity['city'],
                'addressCountry' => $identity['country'],
            ],
            'sameAs' => [$identity['linkedin_url']],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>
</head>
<body>
    <a class="skip-link" href="#contenu-principal">Aller au contenu principal</a>

    <header class="site-header" id="site-header">
        <div class="container nav-inner">
            <a href="#accueil" class="brand" aria-label="Accueil — <?= e($identity['full_name']) ?>">
                <span class="brand-mark" aria-hidden="true"><?= e($identity['initials']) ?></span>
                <span class="brand-text">
                    <strong><?= e($identity['full_name']) ?></strong>
                    <span>Marchés Publics &amp; SI</span>
                </span>
            </a>

            <nav class="main-nav" id="main-nav" aria-label="Navigation principale">
                <a href="#competences">Compétences</a>
                <a href="#parcours">Parcours</a>
                <a href="#projets">Projets</a>
                <a href="#certifications">Certifications</a>
                <a href="#formation">Formation</a>
                <a href="#contact">Contact</a>
                <a href="cv.php" class="nav-cv-link">
                    <?= icon('file-text', 'icon icon-sm') ?>
                    <span>CV</span>
                </a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="icon-btn" id="theme-toggle" aria-label="Basculer le thème clair ou sombre" title="Changer de thème">
                    <span class="theme-icon-light"><?= icon('moon', 'icon icon-sm') ?></span>
                    <span class="theme-icon-dark"><?= icon('sun', 'icon icon-sm') ?></span>
                </button>
                <a href="#contact" class="btn btn-primary btn-sm nav-cta">Me contacter</a>
                <button type="button" class="icon-btn nav-toggle" id="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="main-nav">
                    <span class="menu-open-icon"><?= icon('menu', 'icon') ?></span>
                    <span class="menu-close-icon"><?= icon('x', 'icon') ?></span>
                </button>
            </div>
        </div>
    </header>
