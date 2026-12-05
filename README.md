# api-souk-agricole

## Description

**API Souk Agricole** est une API RESTful développée avec **Laravel 13**, **SQLite** et **Laravel Sanctum** permettant de mettre en relation des agriculteurs locaux et des acheteurs en circuit court. Les producteurs authentifiés par jeton Bearer publient et gèrent leurs offres de récolte (olives, dattes, amandes, agrumes) avec prix, quantité, unité, date de récolte, disponibilité et régions de production. Les visiteurs consultent librement le catalogue paginé, le détail des produits et les annonces filtrées par produit.

## Les quatre rôles

| Rôle | Modèle Laravel | Relations | Description |
|---|---|---|---|
| **Propriétaire** | `App\Models\User` | `hasMany(Annonce::class)` | Agriculteur authentifié par Sanctum qui crée, modifie et supprime uniquement ses propres annonces. |
| **Ressource principale** | `App\Models\Annonce` | `belongsTo(User)`, `belongsTo(Produit)`, `belongsToMany(Region)` | Offre agricole contenant 7 colonnes métier (`titre`, `description`, `prix`, `quantite`, `unite`, `disponible`, `date_recolte`). |
| **Ressource parente** | `App\Models\Produit` | `hasMany(Annonce::class)` | Catégorie agricole en lecture seule (`Olives`, `Dattes`, `Amandes`, `Agrumes`) identifiée par un `slug` unique. |
| **Étiquette** | `App\Models\Region` | `belongsToMany(Annonce::class)` | Régions de production (`Sfax`, `Tozeur`, `Kairouan`, `Nabeul`, `Béja`, `Zaghouan`) liées via la table pivot `annonce_region`. |

## Installation

Prérequis : **PHP 8.3+**, **Composer 2** et extension **SQLite** activée.

### Bash

```bash
git clone https://github.com/malekabdelmaksoud/api-souk-agricole.git
cd api-souk-agricole
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell

```powershell
git clone https://github.com/malekabdelmaksoud/api-souk-agricole.git
cd api-souk-agricole
composer install
copy .env.example .env
php artisan key:generate
New-Item -ItemType File -Force -Path database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

Si Artisan demande s'il doit créer le fichier `database/database.sqlite`, répondez `yes`. L'API est ensuite accessible sur `http://localhost:8000`.

## Comptes de test

Le seeder (`DatabaseSeeder`) crée deux comptes d'agriculteurs prêts à l'emploi :

| Nom | E-mail | Mot de passe | Rôle |
|---|---|---|---|
| Salah Ben Amor | `agriculteur1@example.com` | `password` | Propriétaire d'annonces |
| Fatma Trabelsi | `agriculteur2@example.com` | `password` | Propriétaire d'annonces |

## Endpoints

Toutes les requêtes et réponses utilisent le format JSON (`Accept: application/json`).

| # | Méthode | URI | Accès | Description |
|---|---|---|---|---|
| 1 | `POST` | `/api/login` | Public | Authentifie un agriculteur et renvoie un jeton Sanctum (`201`, ou `422` si invalide). |
| 2 | `POST` | `/api/logout` | `auth:sanctum` | Révoque le jeton d'accès courant (`204 No Content`). |
| 3 | `GET` | `/api/annonces` | Public | Liste paginée des annonces (`?produit=<slug>`, `?per_page=<1..50>`). |
| 4 | `GET` | `/api/annonces/{annonce}` | Public | Détail complet d'une annonce avec relations (`404` si inexistante). |
| 5 | `POST` | `/api/annonces` | `auth:sanctum` | Crée une annonce rattachée à l'agriculteur connecté et synchronise `regions` (`201`). |
| 6 | `PUT/PATCH` | `/api/annonces/{annonce}` | `auth:sanctum` + Policy | Met à jour une annonce (propriétaire uniquement : `200`, sinon `403`). |
| 7 | `DELETE` | `/api/annonces/{annonce}` | `auth:sanctum` + Policy | Supprime une annonce (propriétaire uniquement : `204`, sinon `403`). |
| 8 | `GET` | `/api/produits` | Public | Liste des produits parents avec le compteur `annonces_count`. |
| 9 | `GET` | `/api/produits/{produit}` | Public | Détail d'un produit parent avec `annonces_count` (`404` si inexistant). |

## Authentification par jeton

L'API utilise **Laravel Sanctum** en mode sans état (*stateless*). L'appel à `POST /api/login` avec un e-mail et un mot de passe valides génère un jeton personnel en clair (`plainTextToken`) dont seule l'empreinte hachée est enregistrée dans `personal_access_tokens`.

Pour appeler les routes protégées (`POST /api/logout`, `POST /api/annonces`, `PUT /api/annonces/{id}`, `DELETE /api/annonces/{id}`), envoyez les en-têtes suivants :

```http
Accept: application/json
Authorization: Bearer VOTRE_JETON
```

Un appel à `POST /api/logout` supprime immédiatement le jeton utilisé et renvoie `204 No Content`.

## Codes d'erreur

- **`200 OK`** : Lecture ou mise à jour réussie.
- **`201 Created`** : Connexion réussie (jeton généré) ou annonce créée.
- **`204 No Content`** : Déconnexion ou suppression réussie sans corps de réponse.
- **`401 Unauthorized`** : Jeton absent, invalide ou déjà révoqué sur une route protégée.
- **`403 Forbidden`** : Tentative de modification ou de suppression d'une annonce appartenant à un autre agriculteur (`AnnoncePolicy`).
- **`404 Not Found`** : Identifiant d'annonce ou de produit inexistant.
- **`422 Unprocessable Content`** : Données de requête ou identifiants invalides (messages de validation en français).

## Exemple curl.exe

Création d'une annonce en tant qu'agriculteur connecté (remplacez `VOTRE_JETON` par le jeton reçu depuis `POST /api/login`) :

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer VOTRE_JETON" -d "{\"produit_id\":1,\"titre\":\"Huile d olive Chemlali de Sfax\",\"description\":\"Premiere pression a froid, recolte recente.\",\"prix\":28,\"quantite\":80,\"unite\":\"litre\",\"disponible\":true,\"date_recolte\":\"2026-11-25\",\"regions\":[1,3]}" http://localhost:8000/api/annonces
```

Déconnexion et révocation du jeton courant (`204 No Content`) :

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Collection Postman

La collection Postman v2.1 est fournie dans [docs/postman/api-souk-agricole.postman_collection.json](docs/postman/api-souk-agricole.postman_collection.json).

- **Variables de collection** : `base_url` (`http://localhost:8000`) et `token` (vide par défaut, aucun secret versionné).
- **Script automatique** : la requête `Login` enregistre automatiquement le jeton renvoyé dans `{{token}}` via `pm.collectionVariables.set("token", ...)`, et les requêtes protégées héritent de l'authentification Bearer de la collection.

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Dans le domaine du souk agricole, l'entité `Annonce` représente l'offre commerciale publiée par un agriculteur précis : c'est donc elle qui porte `user_id`, tandis que `Produit` (olives, dattes...) et `Region` (Sfax, Tozeur...) forment un référentiel partagé en lecture seule. `AnnoncePolicy` vérifie que `$user->id === $annonce->user_id` avant toute modification ou suppression. Concrètement, cela empêche un agriculteur concurrent de modifier le prix, de marquer comme indisponible ou de supprimer l'annonce d'un autre producteur.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un acheteur ou un restaurateur qui consulte le souk recherche un type de récolte précis (par exemple : « quelles annonces d'olives sont disponibles ? » via `GET /api/annonces?produit=olives`) plutôt que de parcourir manuellement toutes les pages d'annonces mélangées. Le filtre `?produit=<slug>`, validé en amont par `IndexAnnonceRequest` et appliqué côté SQL par `whereHas`, lui renvoie directement uniquement les offres correspondantes.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

Lors de l'affichage de la liste paginée `GET /api/annonces`, `AnnonceResource` expose pour chaque annonce l'agriculteur (`user`), la catégorie parente (`produit`) et les régions (`regions`). Sans chargement anticipé, la sérialisation d'une page de 10 annonces déclencherait 1 requête pour la liste puis 30 requêtes supplémentaires pour charger ces trois relations ligne par ligne. Ce problème est évité grâce à `Annonce::with(['user', 'produit', 'regions'])` dans `AnnonceController::index`, combiné à `whenLoaded()` dans `AnnonceResource` et `Model::preventLazyLoading(! app()->isProduction())` dans `AppServiceProvider`, qui bloque toute régression en développement et en test.
