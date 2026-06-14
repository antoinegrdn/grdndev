# AquaMobile

Site vitrine + back-office pour un service d'entretien de piscine à domicile.

**Stack :** PHP natif · MySQL · PDO · Bootstrap 5.3 · JavaScript · PHPMailer

---

## Installation locale (Laragon / XAMPP / WAMP)

### 1. Copier le projet

Placez le dossier `aquamobile/` dans votre répertoire web :
- Laragon : `C:\laragon\www\`
- XAMPP   : `C:\xampp\htdocs\`

### 2. Importer la base de données

**Via phpMyAdmin :**
1. Ouvrir phpMyAdmin → `http://localhost/phpmyadmin`
2. Créer une base nommée `aquamobile` (ou laisser le SQL la créer)
3. Importer `database/schema.sql`

**Via ligne de commande :**
```bash
mysql -u root -p < database/schema.sql
```

### 3. Configurer la connexion

Ouvrir `config/database.php` et modifier si nécessaire :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aquamobile');
define('DB_USER', 'root');
define('DB_PASS', '');          // Votre mot de passe MySQL
```

### 4. Installer PHPMailer (optionnel)

Sans PHPMailer, les RDV sont enregistrés en base mais aucun email n'est envoyé.

```bash
cd aquamobile/
composer require phpmailer/phpmailer
```

Puis configurer SMTP dans `config/database.php` :

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'votre@gmail.com');
define('SMTP_PASS', 'votre_mot_de_passe_application');
```

> Pour Gmail : activez **"Mots de passe d'application"** dans votre compte Google (Sécurité → Connexion → Mots de passe d'application).

### 5. Créer le compte administrateur

Ouvrir dans le navigateur :
```
http://localhost/aquamobile/create_admin.php
```

Remplir le formulaire avec :
- **Email :** `admin@aquamobile.fr`
- **Mot de passe :** `admin123` *(ou le vôtre, min. 8 caractères)*

> **Important :** Supprimez ou renommez `create_admin.php` après création du compte.

### 6. Accéder au site

| URL | Description |
|-----|-------------|
| `http://localhost/aquamobile/` | Site vitrine |
| `http://localhost/aquamobile/admin/login.php` | Back-office |

---

## Structure du projet

```
aquamobile/
├── index.php                  ← Page d'accueil (vitrine)
├── send_appointment.php       ← Traitement AJAX du formulaire RDV
├── create_admin.php           ← Création du compte admin (à supprimer après)
│
├── config/
│   └── database.php           ← Connexion PDO + constantes SMTP
│
├── database/
│   └── schema.sql             ← Schéma MySQL (tables admins, clients, appointments)
│
├── admin/
│   ├── auth_check.php         ← Middleware d'authentification session
│   ├── login.php              ← Connexion administrateur
│   ├── logout.php             ← Déconnexion
│   ├── dashboard.php          ← Tableau de bord (stats)
│   ├── appointments.php       ← Liste des rendez-vous (filtres)
│   ├── appointment_show.php   ← Détail d'un rendez-vous
│   ├── appointment_update.php ← Mise à jour statut + note
│   ├── clients.php            ← Liste des clients
│   ├── client_show.php        ← Profil client + historique RDV
│   └── _nav.php               ← Sidebar de navigation
│
├── assets/
│   ├── css/style.css          ← Styles personnalisés (front + admin)
│   └── js/main.js             ← JavaScript (navbar, form AJAX)
│
└── vendor/                    ← Installé par Composer (PHPMailer)
```

---

## Sécurité intégrée

- **PDO** avec requêtes préparées → protection injection SQL
- **`password_hash` / `password_verify`** → mots de passe hashés en bcrypt
- **`session_regenerate_id(true)`** → protection fixation de session
- **`htmlspecialchars`** partout en affichage → protection XSS
- **Validation serveur** sur tous les champs du formulaire
- Erreurs SQL jamais affichées à l'utilisateur (loguées en interne)

---

## Statuts des rendez-vous

| Statut      | Signification                  |
|-------------|-------------------------------|
| `new`       | Nouvelle demande (non traitée) |
| `contacted` | Client contacté                |
| `confirmed` | RDV confirmé                   |
| `cancelled` | Annulé                         |
| `done`      | Intervention terminée          |

---

## Personnalisation rapide

| Ce que vous voulez changer | Où |
|----------------------------|----|
| Numéro WhatsApp | `index.php` — remplacer `33600000000` |
| Email de notification | `config/database.php` → `ADMIN_EMAIL` |
| Zone d'intervention | `index.php` — section Contact |
| Tarifs | `index.php` — section Tarifs |
| Couleur principale | `assets/css/style.css` → `--am-blue` |
