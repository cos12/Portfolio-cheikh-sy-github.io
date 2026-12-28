# Portfolio PHP — Cheikh Oumar Sy

Portfolio professionnel moderne en PHP pur (sans framework ni base de données requise), généré à partir de votre CV.

## Structure du projet

```text
Portfoliou/
├── index.php              # Page principale du portfolio (SEO, JSON-LD, filtres, contact)
├── cv.php                 # Version CV A4 imprimable / exportable en PDF
├── contact.php            # Traitement sécurisé du formulaire (CSRF, honeypot, validation, PRG)
├── vcard.php              # Téléchargement de la fiche contact (.vcf)
├── data/
│   └── profile.php        # Source unique de toutes vos données (CV, projets, certifications)
├── includes/
│   ├── helpers.php        # Échappement XSS, session sécurisée, CSRF, icônes SVG inline
│   ├── header.php         # En-tête HTML, navigation et bascule thème clair/sombre
│   └── footer.php         # Pied de page institutionnel
├── assets/
│   ├── css/style.css      # Design system complet (clair/sombre, responsive)
│   └── js/main.js         # Menu mobile, thème, filtres interactifs, copie rapide, animations
└── storage/
    └── .htaccess          # Protège les messages enregistrés (Apache)
```

## Lancer en local

Avec XAMPP déjà installé sur votre machine :

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t "c:\Users\Cheikh Sy\Desktop\Portfoliou"
```

Puis ouvrez [http://localhost:8000](http://localhost:8000) dans votre navigateur.

## Personnalisation

1. **Mettre à jour vos informations** : modifiez uniquement [data/profile.php](data/profile.php). L'ensemble du portfolio, la page `cv.php` et la fiche `vcard.php` se mettent à jour automatiquement.
2. **Activer l'envoi vers votre Gmail** : le portfolio intègre un client SMTP sécurisé (`includes/mailer.php`, compatible TLS/SSL sans dépendance externe) déjà relié à `cheikhsy396@gmail.com` dans `config/mail.php`.
   - Activez la **validation en deux étapes** sur votre compte Google : `https://myaccount.google.com/security`
   - Créez un **mot de passe d'application** (16 caractères) : `https://myaccount.google.com/apppasswords`
   - Collez ces 16 caractères dans `'password'` dans `config/mail.php` (ou définissez la variable d'environnement `SMTP_PASS`).
   - *Astuce sécurité* : `config/mail.php` est ignoré par Git (`.gitignore`) et protégé par `config/.htaccess`. Les messages sont aussi sauvegardés localement dans `storage/messages.jsonl` et les erreurs SMTP éventuelles sont journalisées dans `storage/mail.log`.
3. **Exporter votre CV en PDF** : ouvrez `/cv.php` puis cliquez sur **Imprimer / Exporter en PDF**.
# Portfolio-cheikh-sy-github.io
