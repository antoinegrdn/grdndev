# MecaMobile — Site vitrine + Back-office

Site vitrine + espace admin pour un mécanicien mobile à domicile (zone Côte d'Azur).  
Stack : **PHP natif · MySQL · PDO · Bootstrap 5.3 · PHPMailer · HTML/CSS/JS**

---

## Structure du projet

```
mecamobile/
├── index.php                       ← Page vitrine (toutes les sections)
├── send_appointment.php            ← Traitement formulaire → DB + email
├── install_admin.php               ← Script d'installation (à supprimer après)
│
├── config/
│   └── database.php                ← Connexion PDO MySQL (singleton)
│
├── database/
│   └── schema.sql                  ← Schéma MySQL (tables admins + appointments)
│
├── admin/
│   ├── auth_check.php              ← Vérification session + helpers partagés
│   ├── login.php                   ← Connexion admin
│   ├── logout.php                  ← Déconnexion
│   ├── dashboard.php               ← Tableau de bord (stats + derniers RDV)
│   ├── appointments.php            ← Liste filtrée + paginée des RDV
│   ├── appointment_show.php        ← Détail d'un RDV + gestion
│   └── appointment_update.php      ← POST : mise à jour statut/note
│
├── assets/
│   ├── css/style.css               ← Styles front + back-office
│   └── js/main.js                  ← JS front + back-office
│
├── vendor/                         ← Généré par Composer (PHPMailer)
│   └── autoload.php
└── README.md
```

---

## 0. Installation complète (ordre à respecter)

```
1. composer require phpmailer/phpmailer
2. Créez la base MySQL : mecamobile
3. Importez database/schema.sql
4. Configurez config/database.php (DB_USER, DB_PASS)
5. Ouvrez http://localhost/mecamobile/install_admin.php
6. SUPPRIMEZ install_admin.php
7. Configurez le SMTP dans send_appointment.php
8. Accès admin : /admin/login.php
   Email : admin@mecamobile.fr
   Mot de passe : admin123
   (Changez le mot de passe via la DB après la 1ère connexion)
```

---

## 1. Installation de PHPMailer (via Composer)

### Prérequis

Avoir [Composer](https://getcomposer.org/) installé sur votre machine ou serveur.

### Commande à exécuter à la racine du projet

```bash
composer require phpmailer/phpmailer
```

Cela crée automatiquement le dossier `vendor/` avec PHPMailer et le fichier `vendor/autoload.php`.

> Si vous n'avez pas Composer, téléchargez PHPMailer manuellement depuis  
> https://github.com/PHPMailer/PHPMailer/releases  
> et placez les fichiers `src/` dans `vendor/PHPMailer/src/`, puis chargez-les manuellement.

---

## 2. Configuration SMTP (envoi d'email)

Ouvrez **`send_appointment.php`** et modifiez le bloc SMTP (lignes ~90-97) :

```php
$mail->Host       = 'smtp.votrehebergeur.com';  // Ex: mail.infomaniak.com
$mail->SMTPAuth   = true;
$mail->Username   = 'contact@mecamobile.fr';    // Votre email d'envoi
$mail->Password   = 'MOT_DE_PASSE_SMTP';         // Mot de passe SMTP réel
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;                         // 587 (TLS) ou 465 (SSL)
```

### Hébergeurs courants

| Hébergeur    | Host SMTP                  | Port |
|-------------|---------------------------|------|
| Infomaniak  | `mail.infomaniak.com`      | 587  |
| OVH         | `ssl0.ovh.net`             | 587  |
| Gmail       | `smtp.gmail.com`           | 587  |
| O2Switch    | `mail.votredomaine.fr`     | 587  |

> **Gmail** : activez l'accès aux applications moins sécurisées ou utilisez un mot de passe d'application.

---

## 3. Modifier le numéro WhatsApp

Recherchez et remplacez **`33600000000`** dans `index.php` par votre numéro au format international **sans le `+`** :

- Numéro français `06 12 34 56 78` → `33612345678`

Exemple de lien WhatsApp :

```
https://wa.me/33612345678?text=Bonjour%2C%20je%20souhaite%20prendre%20rendez-vous...
```

Il y a **3 boutons WhatsApp** dans `index.php` (header, hero, contact) + **1 bouton flottant**.  
Tous doivent utiliser le même numéro.

---

## 4. Mettre le site en ligne

### Étapes FTP classique

1. Téléchargez tous les fichiers sur votre serveur via FTP (FileZilla, etc.)
2. Placez le projet dans le dossier public (`public_html/`, `www/`, `htdocs/`, etc.)
3. Assurez-vous que PHP >= 7.4 est activé
4. Exécutez `composer require phpmailer/phpmailer` sur le serveur (via SSH) ou uploadez le dossier `vendor/` depuis votre machine

### Vérification

- Ouvrez `https://votredomaine.fr` → la page doit s'afficher
- Remplissez le formulaire avec un email de test → vous devez recevoir l'email

### Conseils sécurité

- Ne committez jamais vos mots de passe SMTP dans Git
- Utilisez un fichier `.env` ou des variables d'environnement serveur pour les secrets
- Activez HTTPS (certificat SSL, gratuit avec Let's Encrypt)

---

## 5. Personnalisation rapide

| Élément             | Fichier             | Où chercher            |
|--------------------|---------------------|------------------------|
| Numéro de tél.     | `index.php`         | `06 00 00 00 00`       |
| Email de contact   | `index.php`         | `contact@mecamobile.fr`|
| Email SMTP dest.   | `send_appointment.php` | `addAddress(...)`   |
| Zone géographique  | `index.php`         | Cannes, Antibes…       |
| Tarifs             | `index.php`         | Section `#tarifs`      |
| Couleur principale | `style.css`         | Variable `--red`       |
| Photo hero         | `style.css`         | `.hero-section` background |

---

## 6. Back-office admin

| URL                            | Description                        |
|-------------------------------|-------------------------------------|
| `/admin/login.php`            | Page de connexion admin             |
| `/admin/dashboard.php`        | Tableau de bord (stats globales)    |
| `/admin/appointments.php`     | Liste filtrée des rendez-vous       |
| `/admin/appointment_show.php?id=X` | Détail + gestion d'un RDV     |

### Fonctionnalités

- **Dashboard** : total, nouveaux, confirmés, terminés + derniers RDV
- **Liste** : filtre par statut, service, recherche (nom/tél/plaque), pagination 20/page
- **Détail** : toutes les infos client + boutons d'action rapide (appel, email, WhatsApp)
- **Gestion** : changement de statut (Nouveau / Contacté / Confirmé / Annulé / Terminé) + note admin privée
- **Sécurité** : PDO + requêtes préparées, session PHP, `password_verify()`, whitelist des statuts

### Changer le mot de passe admin

Via phpMyAdmin :
```sql
UPDATE admins
SET password = '$2y$12$...'  -- hash généré avec password_hash()
WHERE email = 'admin@mecamobile.fr';
```

Ou via PHP temporaire :
```php
echo password_hash('NouveauMotDePasse', PASSWORD_BCRYPT);
```

---

## 7. Dépendances

| Dépendance       | Version | Source                                 |
|-----------------|---------|----------------------------------------|
| PHP             | ≥ 7.4   | Votre serveur                          |
| MySQL           | ≥ 5.7   | Votre serveur                          |
| Bootstrap       | 5.3.3   | CDN jsDelivr                           |
| Bootstrap Icons | 1.11.3  | CDN jsDelivr                           |
| PHPMailer       | ^7.0    | `composer require phpmailer/phpmailer` |

---

## Licence

Usage commercial autorisé. Aucune attribution requise.
