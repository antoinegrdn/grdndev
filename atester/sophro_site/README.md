# Sophrologie — Site vitrine + prise de RDV (créneaux) + admin

## Structure
- `public/` : pages publiques (DocumentRoot)
- `admin/`  : espace admin
- `lib/`    : DB + slots + helpers + CSRF
- `sql/`    : schema

## Installation
1) Crée une base MySQL, puis importe `sql/schema.sql`
2) Modifie `config.php` (DB + app_key + email contact)
3) Mets le DocumentRoot de ton hébergement sur `public/`

## Créer un compte admin
En SSH / terminal:
```bash
php seed_admin.php admin@example.com "MotDePasseFort"
```
Puis SUPPRIME `seed_admin.php`.

## Paramètres créneaux
Tout se règle dans `config.php` > `appointments`:
- `slot_duration`
- `open_days`
- `time_ranges`
- `min_notice_minutes`
- `days_ahead`
- `closed_dates`
