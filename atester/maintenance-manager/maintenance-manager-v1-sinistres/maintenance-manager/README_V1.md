# Maintenance Manager — V1 (Sinistres)

## Fonctionnel V1
- Auth (Breeze)
- Rôles : `platform`, `admin`, `maintenance`, `cleaning`
- Localisations (admin) : création / édition
- Sinistres : création, liste, détail, modification
- Statuts sinistre :
  - `en_attente` (par défaut)
  - `en_cours`
  - `fait`
  - `fait_par_entreprise` (nom entreprise obligatoire)

## Inscription (Register)
Les employés s'inscrivent eux-mêmes avec un **code structure** (`organizations.code`).

Champs :
- code structure
- nom & prénom (champ `name`)
- téléphone
- email
- mot de passe

Rôle par défaut à l'inscription : `maintenance` (V1).  
L'admin pourra ensuite changer en `cleaning` (écran de gestion users à faire en V2).

## Seed de démo
`php artisan db:seed` crée :
- Structure : **SCI Altaïr**
- Code : **ALTAIR-9F3K**
- Admin : `admin@altair.test` / `password`

## Photos
Upload sur le disque `public` :
- Commande : `php artisan storage:link`
- Les photos sont accessibles via `/storage/...`

## Déploiement en sous-dossier
Si tu sers l'app sous : `/maintenance-manager/`, Nginx doit réécrire toutes les routes vers `public/index.php`.
(Le 403 vient presque toujours de là si la réécriture n'est pas en place.)
