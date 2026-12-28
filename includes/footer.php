<?php
declare(strict_types=1);

/** @var array<string, mixed> $profile */
$identity = $profile['identity'];
$currentYear = date('Y');
?>
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <span class="brand-mark brand-mark-sm" aria-hidden="true"><?= e($identity['initials']) ?></span>
                <div>
                    <strong><?= e($identity['full_name']) ?></strong>
                    <p><?= e($identity['role_short']) ?> · <?= e($identity['location']) ?></p>
                </div>
            </div>

            <div class="footer-links">
                <a href="#competences">Compétences</a>
                <a href="#parcours">Parcours</a>
                <a href="#projets">Projets</a>
                <a href="#certifications">Certifications</a>
                <a href="cv.php">Version CV</a>
                <a href="vcard.php">vCard (.vcf)</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= e($currentYear) ?> <?= e($identity['full_name']) ?>. Tous droits réservés.</p>
            <p class="footer-contact-inline">
                <a href="mailto:<?= e($identity['email']) ?>"><?= e($identity['email']) ?></a>
                <span aria-hidden="true">·</span>
                <a href="tel:<?= e($identity['phone_href']) ?>"><?= e($identity['phone_display']) ?></a>
            </p>
        </div>
    </footer>

    <div class="toast" id="toast" role="status" aria-live="polite" aria-atomic="true"></div>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
