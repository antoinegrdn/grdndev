# Terres Lentes

MVP Laravel d'un jeu web 2D persistant medieval sandbox.

## Perimetre implemente

- Auth session: inscription, connexion, deconnexion.
- Un personnage persistant par compte avec ressources de depart.
- Map procedurale 2D en cases, affichee en Canvas.
- Couche de rendu organique type carte strategique: regions polygonales, routes, rivieres, reliefs, zoom et camera.
- Streaming de chunks PNG depuis `public/assets/maps/chunks` via `public/assets/maps/map_chunks.json`.
- Biomes: foret, plaine, montagne, riviere, lac, marais.
- Nodes de ressources persistants avec quantite et qualite Q1-Q100.
- Gisements miniers persistants avec profil geologique, reserves, regeneration lente et action de 60 secondes.
- Deplacement lent persistant avec temps calcule par terrain, route et poids.
- Inventaire avec stacks par item, qualite et durabilite.
- Metiers, niveaux, XP et progression par action.
- Arbre de metiers hierarchique pilote par la base: categories, deblocages, specialisations et roles economiques.
- Recolte adjacente, craft, construction.
- Fondation de ville via mairie, territoire et recalcul Camp/Hameau/Village/Ville/Cite.
- Batiments visibles et interactifs sur la map, avec stockage de coffre et transferts joueur/batiment.
- API REST sous `/api/game/*`.

## Installation locale

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Laravel a ete installe avec une base SQLite locale pour tester immediatement. Pour MySQL, configurer `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=terres_lentes
DB_USERNAME=root
DB_PASSWORD=
```

Puis lancer:

```bash
php artisan migrate:fresh --seed
```

## Endpoints principaux

- `GET /api/game/state`
- `GET /api/game/map?radius=13`
- `POST /api/game/move`
- `POST /api/game/mine`
- `POST /api/game/gather`
- `POST /api/game/craft`
- `POST /api/game/build`
- `GET /api/game/buildings/{building}`
- `POST /api/game/buildings/{building}/transfer`

## Verification

```bash
php artisan test
```

## Generation de la map PNG

Les chunks visuels doivent etre places dans `public/assets/maps/chunks` avec le format `A1.png` a `Z26.png`.

```bash
php artisan map:generate-chunks --chunk-size=1920
```

La commande genere `public/assets/maps/map_chunks.json`. Les chunks sont charges a la demande cote Canvas, uniquement quand ils sont visibles.

Les collision maps doivent etre placees dans `public/assets/maps/collisions` avec exactement le meme nom que le chunk visuel correspondant: `chunks/A1.png` utilise automatiquement `collisions/A1.png`, `chunks/B12.png` utilise `collisions/B12.png`, etc. Les dimensions et l'alignement doivent etre identiques au chunk source. La regle est stricte: un pixel `RGB(0,0,0)` est interdit, tout autre pixel est marchable.
