# Boulangerie Manager (V1) — Vitrine one-page + Admin

## Ce que tu as
- Site public: /public/index.php (one-page vitrine)
- Admin: /admin/* (planning, calendrier, stocks, menu, recettes/CA)
- Config: `.env` (nom, tel, adresse, horaires, identifiants admin)
- Stockage V1: fichiers JSON dans /data (rapide, simple)

## Installation (Laragon / WAMP / Apache)
1) Mets le projet dans ton serveur local
2) Assure-toi que la racine web pointe vers le dossier `public/`
3) Renseigne `.env`

## Générer un mot de passe admin (bcrypt)
Dans un terminal:
php -r "echo password_hash('TonMotDePasse', PASSWORD_BCRYPT).PHP_EOL;"

Colle le résultat dans `.env` -> ADMIN_PASSWORD_HASH

Connexion:
/admin/login.php

## Important
- Ne publie pas `.env` (contient des secrets).
- V2 recommandée: Laravel + MySQL (mêmes écrans, meilleure robustesse).
