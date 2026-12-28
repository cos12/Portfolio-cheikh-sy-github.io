<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$profile = load_profile();
$identity = $profile['identity'];
$config = $profile['config'];
?>
<!DOCTYPE html>
<html lang="<?= e($config['lang']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV — <?= e($identity['full_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0F223D;
            --gold: #A97932;
            --ink: #1F2937;
            --muted: #4B5563;
            --border: #D8E0EA;
            --bg: #EEF1F5;
            --paper: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.48;
            font-size: 13.5px;
            padding: 24px 16px 48px;
        }
        .cv-toolbar {
            max-width: 820px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .toolbar-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--navy);
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn:hover { background: #F5F7FA; border-color: #B8C4D4; }
        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
        }
        .btn-primary:hover { background: #183258; }
        .icon { width: 15px; height: 15px; }

        .cv-sheet {
            max-width: 820px;
            margin: 0 auto;
            background: var(--paper);
            padding: 44px 48px;
            border-radius: 10px;
            box-shadow: 0 18px 45px rgba(15, 34, 61, 0.1);
            border: 1px solid rgba(15, 34, 61, 0.06);
        }
        .cv-header {
            border-bottom: 2px solid var(--navy);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .cv-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            text-transform: uppercase;
        }
        .cv-headline {
            font-size: 14px;
            font-weight: 700;
            color: #1F3554;
            margin-top: 4px;
        }
        .cv-contact {
            margin-top: 8px;
            font-size: 12.2px;
            color: var(--muted);
            display: flex;
            flex-wrap: wrap;
            gap: 4px 10px;
        }
        .cv-contact a { color: var(--navy); text-decoration: none; }
        .cv-contact a:hover { text-decoration: underline; }

        section { margin-bottom: 18px; }
        section:last-child { margin-bottom: 0; }
        h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--navy);
            border-bottom: 1.5px solid var(--border);
            padding-bottom: 4px;
            margin-bottom: 10px;
        }
        p.summary { text-align: justify; color: #2B3647; }
        ul { padding-left: 18px; margin-top: 4px; }
        li { margin-bottom: 3px; }
        li strong { color: var(--navy); }

        .exp-item { margin-bottom: 11px; break-inside: avoid; }
        .exp-item:last-child { margin-bottom: 0; }
        .exp-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            flex-wrap: wrap;
        }
        .exp-title { font-weight: 700; color: #111827; }
        .exp-title span { color: var(--navy); font-weight: 600; }
        .exp-date { font-size: 12px; font-weight: 600; color: var(--gold); white-space: nowrap; }

        .edu-row { margin-bottom: 7px; break-inside: avoid; }
        .edu-row:last-child { margin-bottom: 0; }
        .ref {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            color: var(--muted);
        }
        .sites-inline a { color: var(--navy); text-decoration: none; font-weight: 500; }
        .sites-inline a:hover { text-decoration: underline; }
        .langs-line { font-size: 13px; }
        .langs-line strong { color: var(--navy); }

        @media (max-width: 640px) {
            .cv-sheet { padding: 26px 22px; }
            .cv-name { font-size: 21px; }
        }
        @media print {
            body { background: #fff; padding: 0; font-size: 10.5pt; }
            .cv-toolbar { display: none; }
            .cv-sheet {
                max-width: none;
                box-shadow: none;
                border: none;
                border-radius: 0;
                padding: 12mm 14mm;
            }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="cv-toolbar">
        <a href="index.php" class="btn">
            <?= icon('arrow-left', 'icon') ?>
            <span>Retour au portfolio</span>
        </a>
        <div class="toolbar-actions">
            <a href="vcard.php" class="btn">
                <?= icon('download', 'icon') ?>
                <span>Fiche vCard</span>
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <?= icon('printer', 'icon') ?>
                <span>Imprimer / Exporter en PDF</span>
            </button>
        </div>
    </div>

    <article class="cv-sheet">
        <header class="cv-header">
            <h1 class="cv-name"><?= e($identity['full_name']) ?></h1>
            <p class="cv-headline"><?= e($identity['headline']) ?></p>
            <div class="cv-contact">
                <span><?= e($identity['location']) ?></span>
                <span>|</span>
                <span>Tél. : <a href="tel:<?= e($identity['phone_href']) ?>"><?= e($identity['phone_display']) ?></a></span>
                <span>|</span>
                <span>E-mail : <a href="mailto:<?= e($identity['email']) ?>"><?= e($identity['email']) ?></a></span>
                <span>|</span>
                <span>LinkedIn : <a href="<?= e($identity['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($identity['linkedin_display']) ?></a></span>
            </div>
        </header>

        <section>
            <h2>Profil Professionnel</h2>
            <p class="summary"><?= e($identity['summary']) ?></p>
        </section>

        <section>
            <h2>Compétences Clés</h2>
            <ul>
                <?php foreach ($profile['pillars'] as $pillar): ?>
                    <li>
                        <strong><?= e($pillar['title']) ?> :</strong>
                        <?= e(implode(', ', $pillar['items'])) ?>.
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Expériences Professionnelles</h2>
            <?php foreach ($profile['experiences'] as $exp): ?>
                <div class="exp-item">
                    <div class="exp-head">
                        <p class="exp-title">
                            <?= e($exp['role']) ?> — <span><?= e($exp['organization']) ?></span>, <?= e($exp['location']) ?>
                        </p>
                        <span class="exp-date"><?= e($exp['period']) ?></span>
                    </div>
                    <ul>
                        <?php foreach ($exp['highlights'] as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Certifications et Formations Continues</h2>
            <ul>
                <?php foreach ($profile['certifications'] as $cert): ?>
                    <li>
                        <strong><?= e($cert['title']) ?></strong> — <?= e($cert['issuer']) ?>
                        (<?= e($cert['date']) ?><?= $cert['reference'] !== '' ? ', ' . e($cert['reference']) : '' ?>).
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Formation Académique</h2>
            <?php foreach ($profile['education'] as $edu): ?>
                <div class="edu-row">
                    <strong><?= e($edu['degree']) ?></strong> — <?= e($edu['institution']) ?><?= $edu['honors'] !== '' ? ' · ' . e($edu['honors']) : '' ?><?php if ($edu['number'] !== ''): ?> <span class="ref">(<?= e($edu['number']) ?>)</span><?php endif; ?> — <strong><?= e($edu['date']) ?></strong>.
                </div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Projets Majeurs et Digitalisation</h2>
            <ul>
                <?php foreach ($profile['projects'] as $project): ?>
                    <li class="sites-inline">
                        <strong><?= e($project['title']) ?> :</strong> <?= e($project['description']) ?><?php if (!empty($project['url'])): ?> (<a href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($project['url']) ?></a>)<?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($profile['documents'] as $doc): ?>
                    <li>
                        <strong><?= e($doc['title']) ?> :</strong> <?= e($doc['subtitle']) ?> — <?= e($doc['pages']) ?>, <?= e($doc['version']) ?>, <?= e($doc['date']) ?> <span class="ref">(<?= e($doc['reference']) ?>)</span>.
                    </li>
                <?php endforeach; ?>
                <li class="sites-inline">
                    <strong>Sites Web Institutionnels :</strong>
                    <?php
                    $links = [];
                    foreach ($profile['websites'] as $site) {
                        $links[] = '<a href="' . e($site['url']) . '" target="_blank" rel="noopener noreferrer">' . e($site['domain']) . '</a>';
                    }
                    echo implode(', ', $links) . '.';
                    ?>
                </li>
            </ul>
        </section>

        <section>
            <h2>Langues</h2>
            <p class="langs-line">
                <?php
                $langParts = [];
                foreach ($profile['languages'] as $lang) {
                    $langParts[] = '<strong>' . e($lang['name']) . '</strong> : ' . e($lang['level']);
                }
                echo implode(' &nbsp;|&nbsp; ', $langParts);
                ?>
            </p>
        </section>
    </article>
</body>
</html>
