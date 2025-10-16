# Test Technique Laravel – Développeur Senior

## Objectif

L’objectif de ce test est d’évaluer votre capacité à :

- Créer un modèle et une migration pour une entité `Product` avec Eloquent.
- Développer deux routes API pour récupérer et trier les produits de façon optimisée (une pour le tri, une pour le filtrage et la pagination).
- Utiliser Git en créant une branche dédiée et en poussant votre travail.

## Informations
- N'oubliez pas d'ajouter "127.0.0.1       test-laravel-senior.test" dans votre `/etc/hosts`.
- **URL Web (test local)** : `http://test-laravel-senior.test:8081` (modifiez `APP_PORT` si le port 80 est libre).
- **phpMyAdmin** : `http://localhost:8088/` (username: `root`, password: `password`).
- Le projet s'exécute avec Docker via Laravel Sail.
- La configuration BDD est comme ça : 
    DB_CONNECTION=mysql
    DB_HOST=local_db
    DB_PORT=3306
    DB_DATABASE=laravel_test
    DB_USERNAME=root
    DB_PASSWORD=password

---

## Démarrage rapide (Laravel Sail)

1) Installer les dépendances Composer (sans dépendre de PHP local) :

```sh
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php82-composer:latest \
  composer install --ignore-platform-reqs
```

Alternative (une fois Sail prêt) :

```sh
./vendor/bin/sail composer install
```

2) Lancer les conteneurs :

```sh
./vendor/bin/sail up -d
```

3) Générer la clé d'application et exécuter les migrations :

```sh
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
```

4) Accéder aux services :
- Application : `http://test-laravel-senior.test:8081`
- phpMyAdmin : `http://localhost:8088` (host: `local_db`, user: `root`, pass: `password`)

---

## 1. Création d’un Modèle et d’une Migration

Créez un modèle `Product` avec la commande Artisan, incluant les champs suivants :

- `id` (auto-increment, clé primaire)
- `name` (string, non nul)
- `price` (float, non nul)
- `created_at` (géré automatiquement par Laravel via `timestamps`)

```sh
php artisan make:model Product -m
```

Dans la migration générée, adaptez le schéma.

Ensuite, exécutez :

```sh
php artisan migrate
```

---

## 2. Routes API

Créez un contrôleur `ProductController` :

```sh
php artisan make:controller ProductController
```

### a) Récupération des produits triés

- **Route** : `GET /api/products/sorted`
- **Description** : Retourne la liste des produits triés par critère (`price`, `name`, `created_at`) et ordre (`asc` ou `desc`).
- **Paramètres GET** :
  - `orderBy` : Critère de tri (`price`, `name`, `created_at`). Par défaut : `price`.
  - `order` : Ordre (`asc` ou `desc`). Par défaut : `asc`.

### b) Récupération des produits filtrés et paginés

- **Route** : `GET /api/products/recent`
- **Description** : Retourne une liste paginée des produits, avec possibilité de filtrer par nom et plage de prix.
- **Paramètres GET** :
  - `name` : Filtrer par nom (contient).
  - `priceMin` et `priceMax` : Plage de prix.
  - `page` : Numéro de page (par défaut : `1`).
  - `limit` : Nombre d’éléments par page (par défaut : `10`).

Définissez vos routes dans `routes/api.php`

## 3. Tester les Routes

Avec Sail lancé, testez les endpoints (via `curl` ou Postman) :

```sh
curl -X GET "http://test-laravel-senior.test:8081/api/products/sorted?order=desc"
curl -X GET "http://test-laravel-senior.test:8081/api/products/recent"
```

---

## 4. Gestion de la Branche Git

Créez une branche dédiée :

```sh
git checkout -b feature/<USERNAME>
```

Ajoutez les fichiers modifiés et commitez :

```sh
git add .
git commit -m "Ajout de l'API produits avec tri et pagination"
```

Poussez la branche sur le dépôt distant :

```sh
git push origin feature/<USERNAME>
```

---

## Critères d’Évaluation

- Code propre et respect des standards Laravel.
- Bonne organisation du code et utilisation appropriée des commandes Artisan.
- Utilisation efficace d'Eloquent pour la gestion des requêtes.
- Gestion correcte des routes et des paramètres HTTP.
- Bon usage de Git pour la gestion des branches et des commits.

---

## Conclusion

Ce test technique Laravel vous permet de démontrer vos compétences en création d’entités, développement d’API REST optimisées et utilisation de Git. Il s’appuie sur une approche moderne avec Laravel et les outils associés, et doit être testé dans un environnement Docker local pour la cohérence avec notre infrastructure existante.

**Bonne chance !** 🚀
