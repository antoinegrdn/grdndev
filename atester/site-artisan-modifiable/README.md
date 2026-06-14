# Pack site artisan modifiable - V1 enrichie

Ce zip contient un squelette Laravel pour vendre un **site vitrine artisan modifiable en admin**.

## Ce qui est inclus
- page publique one-page artisan
- couleurs modifiables en admin
- textes/titres/boutons modifiables en admin
- logo + image hero uploadables
- services / galerie / avis / FAQ modifiables en admin
- bouton téléphone
- bouton WhatsApp avec message prérempli
- formulaire de contact fonctionnel
- stockage des messages en base + listing dans l'admin
- seed de démonstration

## Important
Ce zip **n'inclut pas `vendor/`, `node_modules/` ni un starter auth complet**.
Il faut partir d'un Laravel neuf puis copier les fichiers du zip dedans.

## Installation rapide
1. créer un projet Laravel neuf
2. copier le contenu du zip dedans
3. configurer `.env`
4. lancer :
   - `php artisan migrate --seed`
   - `php artisan storage:link`
5. installer ou brancher une auth Laravel simple pour protéger `/admin`

## Compte demo du seeder
- email : `demo@example.com`
- mot de passe : `password`

## Utilisation prévue
- tu mets le site en ligne pour ton client
- tu crées son utilisateur
- tu lui donnes email + mot de passe
- il modifie lui-même son site via `/admin`
