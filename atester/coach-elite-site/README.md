# CoachElite — Site portfolio (PHP + Bootstrap)

## 1) Pré-requis
- PHP 8.1+
- MySQL/MariaDB
- (optionnel) SMTP si tu veux un vrai envoi mail (sinon `mail()`)

## 2) Installation rapide
1. Crée une base `coach_portfolio`
2. Importe le SQL ci-dessous
3. Configure `.env` (DB_*, APP_URL, MAIL_*)
4. Ouvre `public/index.php`

## 3) Admin
- URL: `/admin/login.php`
- Crée un admin dans la table `admin_users` (voir SQL)
- Puis: Dashboard / Réservations / Programmes / Messages

## 4) SQL (à importer)

```sql
CREATE TABLE admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NULL
);

-- Mot de passe: admin123 (change-le)
INSERT INTO admin_users (email, password_hash, created_at)
VALUES ('admin@demo.local', '$2b$10$MHCe3jbLO3Nzdug8esdh8u0tIkyuZzJAb8C45jj/6nHZB0wzQje/G', NOW());

CREATE TABLE programs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  subtitle VARCHAR(190) NULL,
  price_eur INT NOT NULL DEFAULT 0,
  duration_weeks INT NOT NULL DEFAULT 4,
  description TEXT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NULL
);

CREATE TABLE leads (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  goal TEXT NOT NULL,
  program_id INT UNSIGNED NOT NULL,
  created_at DATETIME NULL,
  INDEX (program_id)
);

CREATE TABLE reservations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  program_id INT UNSIGNED NOT NULL,
  session_type VARCHAR(60) NOT NULL,
  reserved_date DATE NOT NULL,
  reserved_time TIME NOT NULL,
  status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at DATETIME NULL,
  INDEX (program_id),
  INDEX (status)
);

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(190) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NULL
);
```

## 5) Notes
- SEO basique: meta title/description + sitemap.xml + robots.txt
- WhatsApp: modifie les liens `wa.me/33600000000`
- Google Maps: modifie l’iframe (Cagnes-sur-Mer par défaut)
