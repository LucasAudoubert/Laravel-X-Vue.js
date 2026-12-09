<p align="center"><img src="docs/Laravel-Vue.png" alt="Laravel + Vue.js" width="400"></p>

# KoolApp

Une petite application pour gérer et écouter des musiques, réalisée pendant le cours Laravel / Vue.js.

## Fonctionnalités

- Liste des musiques sous forme de cartes (image, titre, artiste)
- Écoute d'une musique en un clic
- Ajout d'une musique avec son fichier audio et son image
- Modification et suppression d'une musique
- Messages de confirmation après chaque action

## Stack

| Partie | Outils                                            |
| ------ | ------------------------------------------------- |
| Back   | PHP 8.4, Laravel 13, Jetstream                    |
| Front  | Vue 3 (Options API), Inertia.js 2, Tailwind CSS 3 |
| Base   | MySQL                                             |
| Outils | Vite, Pest, Laravel Pint                          |

## Installation

Prérequis : PHP 8.4, Composer, Node, NPM et MySQL (Wamp, Laragon…).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Dans le `.env`, règle la base de données et le stockage des fichiers :

```dotenv
DB_CONNECTION=mysql
DB_DATABASE=KoolApp
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

Crée la base `KoolApp` dans MySQL, puis :

```bash
php artisan migrate --seed
php artisan storage:link
```

Les musiques de test utilisent `storage/app/public/tracks/images/test.jpg` et `storage/app/public/tracks/musics/test.wav`. Ces fichiers ne sont pas dans git : ajoute-les à la main pour voir les images et entendre le son.

## Lancer le projet

Dans deux terminaux :

```bash
php artisan serve   # back
npm run dev         # front
```

Puis ouvre http://localhost:8000/tracks.

Pour envoyer de vrais MP3 depuis le formulaire, augmente dans ton `php.ini` :

```ini
upload_max_filesize = 10M
post_max_size = 15M
```

## Routes

| Méthode | URL                         | Nom              | Rôle                       |
| ------- | --------------------------- | ---------------- | -------------------------- |
| GET     | `/` et `/home`              | `home`           | Page d'accueil             |
| GET     | `/tracks`                   | `tracks.index`   | Liste des musiques         |
| GET     | `/tracks/create`            | `tracks.create`  | Formulaire d'ajout         |
| POST    | `/tracks`                   | `tracks.store`   | Enregistrer une musique    |
| GET     | `/tracks/{track:uuid}/edit` | `tracks.edit`    | Formulaire de modification |
| PUT     | `/tracks/{track:uuid}`      | `tracks.update`  | Modifier une musique       |
| DELETE  | `/tracks/{track:uuid}`      | `tracks.destroy` | Supprimer une musique      |

## Structure

```
app/Http/Controllers/TrackController.php   liste, ajout, modification, suppression
app/Models/Track.php
resources/js/Layouts/MusicLayout.vue       navbar, bandeau, zones de page
resources/js/Components/Track.vue          carte d'une musique
resources/js/Pages/Tracks/                 Index, Create, Edit
routes/web.php
tests/Feature/TrackTest.php
```

## Tests

```bash
php artisan test --compact
```

Les tests utilisent une base SQLite en mémoire : ta base de développement n'est pas touchée.
