<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

start_secure_session();
$profile = load_profile();
$identity = $profile['identity'];
$config = $profile['config'];
$contactFlash = pull_flash('contact_flash');
$formErrors = is_array($contactFlash['errors'] ?? null) ? $contactFlash['errors'] : [];
$formOld = is_array($contactFlash['old'] ?? null) ? $contactFlash['old'] : [];
$formStatus = (string) ($contactFlash['status'] ?? '');
$formMessage = (string) ($contactFlash['message'] ?? '');
$token = csrf_token();

$pageTitle = $identity['full_name'] . ' — Achats, Passation de Marchés & Digitalisation SI';
$pageDescription = $identity['summary_short'];

require __DIR__ . '/includes/header.php';
?>

<main id="contenu-principal">
    <!-- Hero -->
    <section class="hero" id="accueil">
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="availability-pill">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span><?= e($config['availability']) ?></span>
                </div>

                <h1 class="hero-title">
                    <?= e($identity['full_name']) ?>
                </h1>

                <p class="hero-role">
                    Spécialiste en Passation de Marchés
                    <span class="role-sep" aria-hidden="true">|</span>
                    Digitalisation des Systèmes d'Information
                </p>

                <p class="hero-summary">
                    <?= e($identity['summary']) ?>
                </p>

                <div class="hero-meta">
                    <span><?= icon('pin', 'icon icon-sm') ?> <?= e($identity['location']) ?></span>
                    <span aria-hidden="true" class="meta-sep">•</span>
                    <span>Certifié AFD 2024, FIDA / CIF, ARMP &amp; Fortinet</span>
                </div>

                <div class="hero-actions">
                    <a href="#contact" class="btn btn-primary">
                        <span>Discuter d'une mission</span>
                        <?= icon('arrow-right', 'icon icon-sm') ?>
                    </a>
                    <a href="cv.php" class="btn btn-secondary">
                        <?= icon('file-text', 'icon icon-sm') ?>
                        <span>Voir le CV imprimable</span>
                    </a>
                    <a href="vcard.php" class="btn btn-ghost">
                        <?= icon('download', 'icon icon-sm') ?>
                        <span>Fiche contact (.vcf)</span>
                    </a>
                </div>
            </div>

            <aside class="hero-card reveal" aria-label="Synthèse du profil">
                <div class="hero-card-top">
                    <div class="monogram" aria-hidden="true"><?= e($identity['initials']) ?></div>
                    <div class="hero-card-heading">
                        <span class="eyebrow-light">Double Expertise</span>
                        <h2>Conformité &amp; Transformation Digitale</h2>
                    </div>
                </div>

                <div class="metrics-grid">
                    <?php foreach ($profile['metrics'] as $metric): ?>
                        <div class="metric-item">
                            <span class="metric-value"><?= e($metric['value']) ?></span>
                            <span class="metric-label"><?= e($metric['label']) ?></span>
                            <span class="metric-detail"><?= e($metric['detail']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="hero-card-platforms">
                    <span class="eyebrow-light">Environnements &amp; Référentiels</span>
                    <div class="chip-row">
                        <?php foreach ($profile['core_platforms'] as $platform): ?>
                            <span class="chip chip-glass"><?= e($platform) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="hero-card-contact">
                    <a href="mailto:<?= e($identity['email']) ?>" class="quick-link">
                        <?= icon('mail', 'icon icon-sm') ?>
                        <span><?= e($identity['email']) ?></span>
                    </a>
                    <button type="button" class="copy-mini" data-copy="<?= e($identity['email']) ?>" data-label="E-mail copié" aria-label="Copier l'adresse e-mail">
                        <?= icon('copy', 'icon icon-sm') ?>
                    </button>
                </div>
                <div class="hero-card-contact">
                    <a href="tel:<?= e($identity['phone_href']) ?>" class="quick-link">
                        <?= icon('phone', 'icon icon-sm') ?>
                        <span><?= e($identity['phone_display']) ?></span>
                    </a>
                    <button type="button" class="copy-mini" data-copy="<?= e($identity['phone_display']) ?>" data-label="Téléphone copié" aria-label="Copier le numéro de téléphone">
                        <?= icon('copy', 'icon icon-sm') ?>
                    </button>
                </div>
            </aside>
        </div>
    </section>

    <!-- Compétences clés -->
    <section class="section" id="competences">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">Savoir-faire</span>
                <h2 class="section-title">Compétences clés</h2>
                <p class="section-lead">
                    Une approche hybride qui relie la rigueur réglementaire de la commande publique à la solidité technique des systèmes d'information et de la cybersécurité.
                </p>
            </div>

            <div class="pillars-grid">
                <?php foreach ($profile['pillars'] as $pillar): ?>
                    <article class="pillar-card reveal">
                        <div class="pillar-head">
                            <span class="pillar-icon pillar-icon-<?= e($pillar['id']) ?>">
                                <?= icon($pillar['icon'], 'icon') ?>
                            </span>
                            <div>
                                <span class="pillar-eyebrow"><?= e($pillar['eyebrow']) ?></span>
                                <h3><?= e($pillar['title']) ?></h3>
                            </div>
                        </div>
                        <p class="pillar-desc"><?= e($pillar['description']) ?></p>
                        <ul class="pillar-list">
                            <?php foreach ($pillar['items'] as $item): ?>
                                <li><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="chip-row">
                            <?php foreach ($pillar['tags'] as $tag): ?>
                                <span class="chip"><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Expériences professionnelles -->
    <section class="section section-alt" id="parcours">
        <div class="container">
            <div class="section-header section-header-row reveal">
                <div>
                    <span class="section-eyebrow">Parcours</span>
                    <h2 class="section-title">Expériences professionnelles</h2>
                    <p class="section-lead">
                        Interventions au sein d'institutions publiques, de commissions de passation des marchés, de missions diplomatiques et du secteur privé à Nouakchott.
                    </p>
                </div>

                <div class="filter-bar" data-filter-group="experience" role="tablist" aria-label="Filtrer les expériences">
                    <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">Tout</button>
                    <button type="button" class="filter-btn" data-filter="procurement" role="tab" aria-selected="false">Marchés publics</button>
                    <button type="button" class="filter-btn" data-filter="it" role="tab" aria-selected="false">IT &amp; Sécurité</button>
                    <button type="button" class="filter-btn" data-filter="archive" role="tab" aria-selected="false">Archivage</button>
                </div>
            </div>

            <div class="timeline" data-filter-target="experience">
                <?php foreach ($profile['experiences'] as $exp): ?>
                    <?php $cats = implode(' ', $exp['categories']); ?>
                    <article class="timeline-item reveal" data-categories="<?= e($cats) ?>">
                        <div class="timeline-marker <?= !empty($exp['current']) ? 'is-current' : '' ?>" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-top">
                                <div>
                                    <h3><?= e($exp['role']) ?></h3>
                                    <p class="timeline-org">
                                        <strong><?= e($exp['organization']) ?></strong>
                                        <span aria-hidden="true"> · </span>
                                        <span><?= e($exp['location']) ?></span>
                                    </p>
                                </div>
                                <div class="timeline-period-wrap">
                                    <?php if (!empty($exp['current'])): ?>
                                        <span class="badge badge-current">En cours</span>
                                    <?php endif; ?>
                                    <span class="timeline-period"><?= e($exp['period']) ?></span>
                                </div>
                            </div>
                            <ul class="timeline-list">
                                <?php foreach ($exp['highlights'] as $highlight): ?>
                                    <li><?= e($highlight) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Projets majeurs & sites web institutionnels -->
    <section class="section" id="projets">
        <div class="container">
            <div class="section-header section-header-row reveal">
                <div>
                    <span class="section-eyebrow">Réalisations</span>
                    <h2 class="section-title">Projets majeurs et digitalisation</h2>
                    <p class="section-lead">
                        Applications métiers de gestion et d'archivage pour le secteur public, ainsi que des portails web institutionnels.
                    </p>
                </div>

                <div class="filter-bar" data-filter-group="projects" role="tablist" aria-label="Filtrer les réalisations">
                    <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">Tout voir</button>
                    <button type="button" class="filter-btn" data-filter="app" role="tab" aria-selected="false">Applications métiers</button>
                    <button type="button" class="filter-btn" data-filter="web" role="tab" aria-selected="false">Sites institutionnels</button>
                    <button type="button" class="filter-btn" data-filter="doc" role="tab" aria-selected="false">Documentation</button>
                </div>
            </div>

            <div class="projects-grid" data-filter-target="projects">
                <?php foreach ($profile['projects'] as $project): ?>
                    <article class="project-card reveal" data-categories="app">
                        <div class="project-banner project-banner-<?= e($project['accent']) ?>">
                            <span class="project-icon-box">
                                <?= icon($project['icon'], 'icon icon-lg') ?>
                            </span>
                            <span class="project-meta-tag"><?= e($project['meta']) ?></span>
                        </div>
                        <div class="project-body">
                            <h3><?= e($project['title']) ?></h3>
                            <p class="project-subtitle"><?= e($project['subtitle']) ?></p>
                            <p class="project-desc"><?= e($project['description']) ?></p>
                            <div class="chip-row">
                                <?php foreach ($project['stack'] as $tech): ?>
                                    <span class="chip"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php if (!empty($project['url'])): ?>
                                <div class="project-actions">
                                    <a href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer" class="project-link">
                                        <span><?= e($project['url_label'] ?? 'Ouvrir le lien') ?></span>
                                        <?= icon('external', 'icon icon-sm') ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>

                <div class="websites-panel reveal" data-categories="web">
                    <div class="websites-panel-head">
                        <div class="websites-title-wrap">
                            <span class="pillar-icon pillar-icon-platforms">
                                <?= icon('globe', 'icon') ?>
                            </span>
                            <div>
                                <span class="pillar-eyebrow">Présence Web</span>
                                <h3>Sites Web Institutionnels</h3>
                            </div>
                        </div>
                        <span class="badge"><?= count($profile['websites']) ?> portails</span>
                    </div>

                    <div class="websites-grid">
                        <?php foreach ($profile['websites'] as $site): ?>
                            <a href="<?= e($site['url']) ?>" target="_blank" rel="noopener noreferrer" class="website-card">
                                <div>
                                    <strong class="website-domain"><?= e($site['domain']) ?></strong>
                                    <span class="website-type"><?= e($site['type']) ?></span>
                                </div>
                                <span class="website-ext" aria-hidden="true">
                                    <?= icon('external', 'icon icon-sm') ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php foreach ($profile['documents'] as $doc): ?>
                    <article class="doc-panel reveal" data-categories="doc">
                        <div class="doc-panel-head">
                            <div class="doc-title-wrap">
                                <span class="pillar-icon pillar-icon-procurement">
                                    <?= icon('file-text', 'icon') ?>
                                </span>
                                <div>
                                    <span class="pillar-eyebrow">Documentation Fonctionnelle · <?= e($doc['reference']) ?></span>
                                    <h3><?= e($doc['title']) ?></h3>
                                    <p class="doc-subtitle"><?= e($doc['subtitle']) ?></p>
                                </div>
                            </div>
                            <div class="doc-badges">
                                <span class="badge"><?= e($doc['version']) ?></span>
                                <span class="badge"><?= e($doc['pages']) ?></span>
                                <span class="mono-ref"><?= e($doc['date']) ?></span>
                            </div>
                        </div>

                        <p class="doc-desc"><?= e($doc['description']) ?></p>

                        <div class="doc-stats">
                            <?php foreach ($doc['stats'] as $stat): ?>
                                <div class="doc-stat">
                                    <span class="doc-stat-value"><?= e($stat['value']) ?></span>
                                    <span class="doc-stat-label"><?= e($stat['label']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="doc-footer">
                            <div class="chip-row">
                                <?php foreach ($doc['tags'] as $tag): ?>
                                    <span class="chip"><?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="doc-actions">
                                <a href="<?= e($doc['file']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                    <?= icon('external', 'icon icon-sm') ?>
                                    <span>Consulter le PDF</span>
                                </a>
                                <a href="<?= e($doc['file']) ?>" download="<?= e($doc['filename']) ?>" class="btn btn-secondary btn-sm">
                                    <?= icon('download', 'icon icon-sm') ?>
                                    <span>Télécharger (<?= e($doc['size']) ?>)</span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Certifications & formations continues -->
    <section class="section section-alt" id="certifications">
        <div class="container">
            <div class="section-header section-header-row reveal">
                <div>
                    <span class="section-eyebrow">Accréditations</span>
                    <h2 class="section-title">Certifications et formations continues</h2>
                    <p class="section-lead">
                        Reconnaissances officielles en passation des marchés internationaux, cybersécurité, cloud et business intelligence.
                    </p>
                </div>

                <div class="filter-bar" data-filter-group="certs" role="tablist" aria-label="Filtrer les certifications">
                    <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">Toutes (<?= count($profile['certifications']) ?>)</button>
                    <button type="button" class="filter-btn" data-filter="procurement" role="tab" aria-selected="false">Marchés publics</button>
                    <button type="button" class="filter-btn" data-filter="cyber" role="tab" aria-selected="false">Cybersécurité</button>
                    <button type="button" class="filter-btn" data-filter="tech" role="tab" aria-selected="false">Cloud &amp; Data</button>
                </div>
            </div>

            <div class="certs-grid" data-filter-target="certs">
                <?php foreach ($profile['certifications'] as $cert): ?>
                    <?php
                    $catLabel = match ($cert['category']) {
                        'procurement' => 'Marchés publics',
                        'cyber' => 'Cybersécurité',
                        default => 'Cloud & Data',
                    };
                    ?>
                    <article class="cert-card reveal <?= !empty($cert['featured']) ? 'is-featured' : '' ?>" data-categories="<?= e($cert['category']) ?>">
                        <div class="cert-top">
                            <span class="cert-cat cert-cat-<?= e($cert['category']) ?>"><?= e($catLabel) ?></span>
                            <span class="cert-icon" aria-hidden="true"><?= icon('award', 'icon icon-sm') ?></span>
                        </div>
                        <h3><?= e($cert['title']) ?></h3>
                        <p class="cert-issuer"><?= e($cert['issuer']) ?></p>
                        <div class="cert-footer">
                            <span class="cert-date"><?= e($cert['date']) ?></span>
                            <?php if ($cert['reference'] !== ''): ?>
                                <span class="mono-ref"><?= e($cert['reference']) ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Formation académique & langues -->
    <section class="section" id="formation">
        <div class="container">
            <div class="edu-lang-grid">
                <div>
                    <div class="section-header reveal">
                        <span class="section-eyebrow">Diplômes</span>
                        <h2 class="section-title">Formation académique</h2>
                    </div>

                    <div class="edu-list">
                        <?php foreach ($profile['education'] as $edu): ?>
                            <article class="edu-card reveal">
                                <div class="edu-icon" aria-hidden="true">
                                    <?= icon('graduation', 'icon') ?>
                                </div>
                                <div class="edu-content">
                                    <div class="edu-top">
                                        <h3><?= e($edu['degree']) ?></h3>
                                        <span class="timeline-period"><?= e($edu['date']) ?></span>
                                    </div>
                                    <p class="edu-institution"><?= e($edu['institution']) ?></p>
                                    <?php if ($edu['number'] !== '' || $edu['honors'] !== ''): ?>
                                        <div class="edu-meta">
                                            <?php if ($edu['number'] !== ''): ?>
                                                <span class="mono-ref"><?= e($edu['number']) ?></span>
                                            <?php endif; ?>
                                            <?php if ($edu['honors'] !== ''): ?>
                                                <span class="edu-honors"><?= e($edu['honors']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <div class="section-header reveal">
                        <span class="section-eyebrow">Communication</span>
                        <h2 class="section-title">Langues</h2>
                    </div>

                    <div class="lang-card reveal">
                        <div class="lang-card-head">
                            <?= icon('languages', 'icon icon-sm') ?>
                            <span>Environnements francophones, anglophones &amp; régionaux</span>
                        </div>
                        <div class="lang-list">
                            <?php foreach ($profile['languages'] as $lang): ?>
                                <div class="lang-item">
                                    <div class="lang-row">
                                        <span class="lang-name">
                                            <span class="lang-code"><?= e($lang['code']) ?></span>
                                            <?= e($lang['name']) ?>
                                        </span>
                                        <span class="lang-level"><?= e($lang['level']) ?></span>
                                    </div>
                                    <div class="progress-track" role="progressbar" aria-label="<?= e($lang['name']) ?>" aria-valuenow="<?= (int) $lang['percent'] ?>" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-fill" style="--progress: <?= (int) $lang['percent'] ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="section section-alt" id="contact">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">Échanger</span>
                <h2 class="section-title">Me contacter</h2>
                <p class="section-lead">
                    Un besoin d'accompagnement en passation de marchés publics, de dématérialisation, d'archivage numérique ou d'infrastructure informatique ? Écrivez-moi directement.
                </p>
            </div>

            <div class="contact-grid">
                <div class="contact-info reveal">
                    <div class="contact-card">
                        <div class="contact-item">
                            <span class="contact-icon"><?= icon('mail', 'icon icon-sm') ?></span>
                            <div class="contact-text">
                                <span class="contact-label">E-mail</span>
                                <a href="mailto:<?= e($identity['email']) ?>"><?= e($identity['email']) ?></a>
                            </div>
                            <button type="button" class="copy-btn" data-copy="<?= e($identity['email']) ?>" data-label="E-mail copié" aria-label="Copier l'e-mail">
                                <?= icon('copy', 'icon icon-sm') ?>
                            </button>
                        </div>

                        <div class="contact-item">
                            <span class="contact-icon"><?= icon('phone', 'icon icon-sm') ?></span>
                            <div class="contact-text">
                                <span class="contact-label">Téléphone / WhatsApp</span>
                                <a href="tel:<?= e($identity['phone_href']) ?>"><?= e($identity['phone_display']) ?></a>
                            </div>
                            <button type="button" class="copy-btn" data-copy="<?= e($identity['phone_display']) ?>" data-label="Numéro copié" aria-label="Copier le téléphone">
                                <?= icon('copy', 'icon icon-sm') ?>
                            </button>
                        </div>

                        <div class="contact-item">
                            <span class="contact-icon"><?= icon('linkedin', 'icon icon-sm') ?></span>
                            <div class="contact-text">
                                <span class="contact-label">LinkedIn</span>
                                <a href="<?= e($identity['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e($identity['linkedin_display']) ?>
                                </a>
                            </div>
                            <a href="<?= e($identity['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer" class="copy-btn" aria-label="Ouvrir LinkedIn">
                                <?= icon('external', 'icon icon-sm') ?>
                            </a>
                        </div>

                        <div class="contact-item">
                            <span class="contact-icon"><?= icon('pin', 'icon icon-sm') ?></span>
                            <div class="contact-text">
                                <span class="contact-label">Localisation</span>
                                <span><?= e($identity['location']) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="contact-cta-row">
                        <a href="https://wa.me/<?= e($identity['whatsapp_number']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-block">
                            <?= icon('phone', 'icon icon-sm') ?>
                            <span>Contacter sur WhatsApp</span>
                        </a>
                        <a href="vcard.php" class="btn btn-ghost btn-block">
                            <?= icon('download', 'icon icon-sm') ?>
                            <span>Enregistrer la vCard</span>
                        </a>
                    </div>
                </div>

                <div class="contact-form-wrap reveal">
                    <?php if ($formMessage !== ''): ?>
                        <div class="alert <?= $formStatus === 'success' ? 'alert-success' : 'alert-error' ?>" role="alert">
                            <?= e($formMessage) ?>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="post" class="contact-form" id="contact-form" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Ne pas remplir ce champ</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nom complet <span aria-hidden="true">*</span></label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    required
                                    maxlength="100"
                                    placeholder="Ex. Aminata Diallo"
                                    value="<?= e((string) ($formOld['name'] ?? '')) ?>"
                                    class="<?= isset($formErrors['name']) ? 'is-invalid' : '' ?>"
                                >
                                <?php if (isset($formErrors['name'])): ?>
                                    <span class="field-error"><?= e((string) $formErrors['name']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="email">Adresse e-mail <span aria-hidden="true">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    required
                                    maxlength="150"
                                    placeholder="nom@organisation.mr"
                                    value="<?= e((string) ($formOld['email'] ?? '')) ?>"
                                    class="<?= isset($formErrors['email']) ? 'is-invalid' : '' ?>"
                                >
                                <?php if (isset($formErrors['email'])): ?>
                                    <span class="field-error"><?= e((string) $formErrors['email']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="organization">Organisation</label>
                                <input
                                    type="text"
                                    id="organization"
                                    name="organization"
                                    maxlength="120"
                                    placeholder="Institution, entreprise ou bailleur"
                                    value="<?= e((string) ($formOld['organization'] ?? '')) ?>"
                                >
                            </div>

                            <div class="form-group">
                                <label for="subject">Objet <span aria-hidden="true">*</span></label>
                                <select id="subject" name="subject" required class="<?= isset($formErrors['subject']) ? 'is-invalid' : '' ?>">
                                    <?php $oldSubject = (string) ($formOld['subject'] ?? ''); ?>
                                    <option value="">Sélectionnez un sujet</option>
                                    <option value="Passation de marchés" <?= $oldSubject === 'Passation de marchés' ? 'selected' : '' ?>>Conseil / Passation de marchés</option>
                                    <option value="Digitalisation & Archivage" <?= $oldSubject === 'Digitalisation & Archivage' ? 'selected' : '' ?>>Digitalisation &amp; Archivage numérique</option>
                                    <option value="IT & Cybersécurité" <?= $oldSubject === 'IT & Cybersécurité' ? 'selected' : '' ?>>Infrastructure IT &amp; Cybersécurité</option>
                                    <option value="Opportunité professionnelle" <?= $oldSubject === 'Opportunité professionnelle' ? 'selected' : '' ?>>Opportunité professionnelle</option>
                                    <option value="Autre demande" <?= $oldSubject === 'Autre demande' ? 'selected' : '' ?>>Autre demande</option>
                                </select>
                                <?php if (isset($formErrors['subject'])): ?>
                                    <span class="field-error"><?= e((string) $formErrors['subject']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Message <span aria-hidden="true">*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                maxlength="3000"
                                placeholder="Présentez brièvement votre contexte, votre besoin ou votre calendrier..."
                                class="<?= isset($formErrors['message']) ? 'is-invalid' : '' ?>"
                            ><?= e((string) ($formOld['message'] ?? '')) ?></textarea>
                            <?php if (isset($formErrors['message'])): ?>
                                <span class="field-error"><?= e((string) $formErrors['message']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-submit-row">
                            <button type="submit" class="btn btn-primary">
                                <?= icon('send', 'icon icon-sm') ?>
                                <span>Envoyer le message</span>
                            </button>
                            <p class="form-note">Réponse rapide par e-mail ou téléphone.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
