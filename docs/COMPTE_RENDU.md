# Compte rendu – TP 3 : Gestion des Formulaires dans Laravel

**Module :** INF4041 – Technologies Web Avancées  
**Niveau :** 4ème Année G. Informatique – Session Automne 2027  
**Application :** `tp3Formulaire` (branche `newapp`)  
**Environnement :** PHP 8.5.5, Composer 2.9.7, Laravel 12.12.2

---

## 1. Objectifs du TP

- Comprendre et mettre en œuvre le cycle complet de traitement d'un formulaire sous Laravel (POST, PUT, PATCH, DELETE).
- Sécuriser les formulaires contre les attaques CSRF avec `@csrf` et simuler les verbes HTTP avec `@method`.
- Valider les données entrantes côté serveur avec `$request->validate()` et gérer les erreurs (`@error`, `old()`).
- Réaliser une application CRUD complète basée sur un tableau associatif PHP conservé en session (sans Modèle ni Migration).

## 2. Réalisation étape par étape

### Étape 1 – Création du projet et configuration

```bash
composer create-project laravel/laravel tp3-formulaires "12.*" --no-scripts
php -r "copy('.env.example', '.env');"
php artisan key:generate
```

Configuration sans base de données dans `.env` :

```env
SESSION_DRIVER=file
CACHE_STORE=file
```

Puis `php artisan config:clear`, `php artisan serve` et `php artisan make:controller ProduitController`.

### Étape 2 – Déclaration des routes (`routes/web.php`)

Sept routes CRUD ont été déclarées : `produits.index`, `produits.create`, `produits.store`, `produits.edit`, `produits.update`, `produits.patchStatut` et `produits.destroy`, plus la redirection de `/` vers `produits.index`. La commande `php artisan route:list` confirme les verbes GET, POST, PUT, PATCH et DELETE.

### Étape 3 – Contrôleur `ProduitController`

- `getProduits()` initialise trois produits de démonstration dans `session('produits')` si la clé n'existe pas et retourne le tableau.
- `index()` et `create()` renvoient les vues correspondantes.
- `store()` valide les champs, calcule `max(array_keys($produits)) + 1` pour le nouvel identifiant, enregistre en session et redirige avec un message flash `success`.
- `edit()` et `update()` vérifient l'existence de l'identifiant avec `abort_unless(..., 404)` puis mettent à jour toutes les colonnes (PUT).
- `updateStatut()` réalise une modification partielle (PATCH) : bascule `Disponible` ↔ `Rupture` sans toucher aux autres champs.
- `destroy()` supprime l'entrée du tableau avec `unset()`.

Règles de validation communes à `store()` et `update()` :

```php
'nom' => 'required|string|min:3|max:100',
'categorie' => 'required|string|min:2',
'prix' => 'required|numeric|gt:0',
'statut' => 'required|in:Disponible,Rupture',
```

### Étapes 4 à 6 – Vues Blade

- `produits/index.blade.php` : liste avec `@forelse`, messages flash `session('success')`, formulaire PATCH (`@csrf` + `@method('PATCH')`) et formulaire DELETE (`@csrf` + `@method('DELETE')` avec confirmation JavaScript).
- `produits/create.blade.php` : formulaire POST avec `@csrf`, `old()` et `@error` sur chaque champ.
- `produits/edit.blade.php` : formulaire PUT avec `@csrf`, `@method('PUT')`, valeurs pré-remplies via `old('champ', $produit['champ'])` et `@error`.

Les libellés des boutons ont été simplifiés (suffixes `(POST)`, `(PUT)`, `(PATCH)` retirés) tout en conservant les directives `@csrf` et `@method`.

## 3. Cycle de traitement observé

1. Saisie de l'utilisateur dans le navigateur.
2. Envoi d'une requête POST (ou simulée PUT/PATCH/DELETE via `@method`).
3. Vérification du jeton CSRF (`@csrf`) : sans jeton, Laravel renvoie **419 Page Expired**.
4. Réception de la requête dans `ProduitController` via l'objet `Request`.
5. Validation avec `$request->validate([...])`.
6. En cas d'échec : redirection automatique vers le formulaire avec `$errors` et `old()`.
7. En cas de succès : mise à jour du tableau en session et redirection vers `/produits` avec message flash.

## 4. Tests effectués et résultats

| Test | Procédure | Résultat attendu | Résultat obtenu |
|------|-----------|------------------|-----------------|
| Protection CSRF | Retirer `@csrf` puis soumettre `create` | HTTP 419 Page Expired | **419** confirmé |
| Validation | `nom=ab`, `prix=-5` | Messages `@error` + `old()` conservés | `The nom field must be at least 3 characters.`, `The prix field must be greater than 0.`, valeurs `ab` et `-5` conservées |
| Ajout (POST) | Formulaire `create` valide | Nouveau produit en session + message de succès | Produit ajouté, redirection 302, message affiché |
| Modification (PUT) | Formulaire `edit` | Toutes les colonnes mises à jour | Modification appliquée, message « Produit modifie avec succes (PUT). » |
| Modification partielle (PATCH) | Bouton « Basculer statut » | Uniquement le statut inversé | Bascule `Disponible` ↔ `Rupture` confirmée |
| Suppression (DELETE) | Bouton « Supprimer » | Produit retiré de la session | Produit supprimé, message confirmé |
| Sécurité `edit` | `GET /produits/999/edit` | HTTP 404 | **404** confirmé |
| Style de code | `vendor/bin/pint --test` | Aucune erreur | **passed** |

## 5. Captures d'écran

### Liste des produits (index)
![Liste des produits](screenshots/01-liste-produits.png)

### Formulaire d'ajout (create)
![Formulaire d'ajout](screenshots/02-formulaire-ajout.png)

### Formulaire de modification (edit)
![Formulaire de modification](screenshots/03-formulaire-modification.png)

### Test CSRF – erreur 419 Page Expired
![Erreur 419](screenshots/04-erreur-419-csrf.png)

### Test de validation – `@error` et `old()`
![Validation et anciennes saisies](screenshots/05-validation-erreurs.png)

## 6. Conclusion

Le cycle complet de traitement des formulaires Laravel a été mis en œuvre et vérifié : protection CSRF, simulation des verbes HTTP, validation côté serveur avec conservation des saisies, et CRUD complet en session sans base de données. L'ensemble des tests (419, validation, POST, PUT, PATCH, DELETE, 404) a réussi, confirmant la conformité avec les objectifs du TP.
