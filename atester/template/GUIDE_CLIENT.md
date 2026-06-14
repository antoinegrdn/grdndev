# Guide de personnalisation — Template Vitrine Business

## Livrer un site en 24h

### 1. Dupliquer le projet

```bash
cp -r template/ mon-client-nom/
cd mon-client-nom/
cp .env.example .env
php artisan key:generate
```

---

### 2. Modifier config/site.php (5 minutes)

C'est **le seul fichier à éditer** pour personnaliser 90% du site.

```php
// config/site.php
'name'    => 'Plombier Martin',       // Nom affiché partout
'tagline' => 'Votre plombier à Lyon', // Sous-titre
'phone'   => '06 00 00 00 00',
'email'   => 'contact@plombier-martin.fr',
'address' => '5 rue de la Paix, 69001 Lyon',
'zone'    => 'Lyon et agglomération',
'hours'   => 'Lun–Sam : 8h–19h',

'colors' => [
    'primary'   => '#3498db',  // Couleur principale (boutons, accents)
    'secondary' => '#1a252f',  // Navbar, footer
    'accent'    => '#27ae60',  // Bouton "Appeler"
],

'whatsapp' => [
    'enabled' => true,
    'number'  => '33600000000',
],
```

---

### 3. Remplacer les images

Déposer dans `public/images/` :

| Fichier                  | Taille recommandée | Description              |
|--------------------------|--------------------|--------------------------|
| `hero.jpg`               | 1920×1080          | Photo fond page accueil  |
| `service-plomberie.jpg`  | 800×500            | Photo service 1          |
| `service-electricite.jpg`| 800×500            | Photo service 2          |
| `service-renovation.jpg` | 800×500            | Photo service 3          |
| `service-urgence.jpg`    | 800×500            | Photo service 4          |
| `logo.png`               | 200px hauteur max  | Logo (optionnel)         |

> Si une image manque, le site reste fonctionnel (fallback icône ou gradient).

---

### 4. Configurer l'envoi d'emails

Dans `.env` :

```env
# Option A — Logs locaux (test, pas d'envoi réel)
MAIL_MAILER=log

# Option B — Mailtrap (recette / test)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=xxx
MAIL_PASSWORD=xxx

# Option C — OVH / IONOS / Gmail SMTP (production)
MAIL_MAILER=smtp
MAIL_HOST=ssl0.ovh.net
MAIL_PORT=465
MAIL_SCHEME=ssl
MAIL_USERNAME=contact@monsite.fr
MAIL_PASSWORD=motdepasse
MAIL_FROM_ADDRESS=contact@monsite.fr

CONTACT_EMAIL=contact@monsite.fr
```

---

### 5. Configurer l'URL locale (Laragon)

Dans `.env` :
```env
APP_URL=http://mon-client.test
```

Dans Laragon → Menu → Apache → `sites-enabled` → ajouter un vhost.
Ou simplement mettre le dossier dans `C:\laragon\www\` pour l'URL automatique.

---

### 6. Ajouter / retirer des services

Dans `config/site.php`, modifier le tableau `services` :

```php
'services' => [
    [
        'icon'        => 'bi-droplet-fill',  // Icône Bootstrap Icons
        'title'       => 'Plomberie',
        'description' => 'Description courte...',
        'image'       => 'images/service-plomberie.jpg',
    ],
    // Ajouter autant de services que voulu
],
```

Icônes disponibles : https://icons.getbootstrap.com

---

### 7. Désactiver le bouton WhatsApp

```php
'whatsapp' => [
    'enabled' => false,
],
```

---

### 8. Mettre en production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Puis configurer le virtual host Apache/Nginx pointant vers `/public`.

---

## Structure des fichiers

```
template/
├── config/site.php              ← TOUT personnaliser ici
├── public/
│   ├── css/custom.css           ← CSS (variables CSS uniquement)
│   └── images/                  ← Remplacer les photos
├── resources/views/
│   ├── layouts/app.blade.php    ← Structure HTML globale
│   ├── components/
│   │   ├── navbar.blade.php
│   │   ├── footer.blade.php
│   │   └── whatsapp-button.blade.php
│   ├── pages/
│   │   ├── home.blade.php
│   │   ├── services.blade.php
│   │   └── contact.blade.php
│   └── emails/contact.blade.php ← Email reçu à chaque formulaire
├── app/Http/Controllers/
│   ├── PageController.php
│   └── ContactController.php
└── routes/web.php
```
