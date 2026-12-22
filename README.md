# TP3 – Gestion des Formulaires dans Laravel

Application Laravel 12 de gestion de produits (CRUD complet) utilisant des tableaux associatifs PHP stockés en session, sans modèle ni migration.

## Objectifs

- Mettre en œuvre le cycle complet de traitement d'un formulaire (`POST`, `PUT`, `PATCH`, `DELETE`).
- Sécuriser les formulaires avec `@csrf` et simuler les verbes HTTP avec `@method`.
- Valider les données côté serveur avec `$request->validate()` et afficher `@error` / conserver `old()`.
- Réaliser un CRUD complet en session.

## Prérequis

- PHP >= 8.2 (testé avec PHP 8.5.5)
- Composer >= 2
- Aucune base de données requise (`SESSION_DRIVER=file`, `CACHE_STORE=file`)

## Installation et lancement

```bash
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan config:clear
php artisan serve
```

Ouvrir ensuite : http://127.0.0.1:8000/produits

## Configuration `.env`

```env
SESSION_DRIVER=file
CACHE_STORE=file
```

## Routes

| Verbe | URI | Nom | Action |
|-------|-----|-----|--------|
| GET | `/` | – | Redirection vers `produits.index` |
| GET | `/produits` | `produits.index` | Liste des produits |
| GET | `/produits/create` | `produits.create` | Formulaire d'ajout |
| POST | `/produits` | `produits.store` | Ajout (validation + session) |
| GET | `/produits/{id}/edit` | `produits.edit` | Formulaire de modification |
| PUT | `/produits/{id}` | `produits.update` | Modification complète |
| PATCH | `/produits/{id}/statut` | `produits.patchStatut` | Bascule du statut uniquement |
| DELETE | `/produits/{id}` | `produits.destroy` | Suppression |

Vérifier avec `php artisan route:list`.

## Structure du projet

- `routes/web.php` : déclaration des routes CRUD.
- `app/Http/Controllers/ProduitController.php` : `getProduits()`, `index`, `create`, `store`, `edit`, `update`, `updateStatut`, `destroy`.
- `resources/views/produits/index.blade.php` : tableau des produits, formulaire PATCH et formulaire DELETE.
- `resources/views/produits/create.blade.php` : formulaire POST avec `@csrf`, `old()` et `@error`.
- `resources/views/produits/edit.blade.php` : formulaire PUT avec `@csrf`, `@method('PUT')`, `old()` et `@error`.
- `docs/COMPTE_RENDU.md` : compte rendu détaillé du TP.
- `docs/screenshots/` : captures d'écran des différentes étapes.

## Captures d'écran

### Liste des produits
![Liste des produits](docs/screenshots/01-liste-produits.png)

### Formulaire d'ajout (POST)
![Formulaire d'ajout](docs/screenshots/02-formulaire-ajout.png)

### Formulaire de modification (PUT)
![Formulaire de modification](docs/screenshots/03-formulaire-modification.png)

### Test de protection CSRF (HTTP 419)
![Erreur 419 Page Expired](docs/screenshots/04-erreur-419-csrf.png)

### Test de validation (`@error` et `old()`)
![Erreurs de validation et anciennes valeurs](docs/screenshots/05-validation-erreurs.png)

## Tests manuels

1. **CSRF** : retirer `@csrf` de `create.blade.php`, soumettre le formulaire → erreur `419 Page Expired`, puis rétablir `@csrf`.
2. **Validation** : soumettre `nom="ab"` et `prix=-5` → retour au formulaire avec les messages `@error` et les anciennes valeurs `old()`.
3. **CRUD** : ajouter (POST), modifier (PUT), basculer le statut (PATCH), supprimer (DELETE).
