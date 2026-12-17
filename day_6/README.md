# Day 6 — SQL & ORM

## Objectif du day

Apprendre à manipuler une base de données dans Symfony :

- comprendre les bases de SQL (tables, colonnes, types, contraintes) ;
- créer une table avec une requête SQL brute ;
- configurer une connexion à une base de données ;
- utiliser PDO pour exécuter des requêtes ;
- plus tard : découvrir l’ORM Doctrine et comparer SQL / ORM.

## Prérequis

- PHP 8.2+ avec les extensions PDO, `pdo_sqlite` (et `pdo_mysql` disponible) ;
- Composer ;
- CLI Symfony pour le serveur local ;
- pour cet exercice : **pas de serveur MySQL nécessaire**, on utilise SQLite (fichier local).

## Structure du jour

Pour l’instant, seul **ex00** est réalisé :

```text
day_6/
├── en.subject.pdf
├── README.md
└── ex00/   # application Symfony autonome : création de la table persons en SQL
```

Comme au Day 5, chaque exercice est une application Symfony autonome avec son propre `composer.json`, `composer.lock` et `vendor/` non versionné.

---

## Installation depuis un clone

```sh
cd day_6/ex00
composer install
php bin/console about
```

Le projet a été créé de zéro avec :

```sh
composer create-project symfony/skeleton:"7.4.*" ex00
cd ex00
composer require symfony/twig-bundle
```

---

## ex00 — Créer une table SQL

### Ce qui a été fait

- configuration d’une base **SQLite** dans `config/services.yaml` :

  ```yaml
  parameters:
      app.database_path: '%kernel.project_dir%/var/data.db'
  ```

- contrôleur `src/Controller/Ex00Controller.php` avec :
  - `index()` : route par attribut `#[Route('/ex00', name: 'ex00_index')]`, rend `templates/ex00/index.html.twig` ;
  - `create()` : pas d’attribut `Route`, sa route est déclarée dans `config/routes.yaml` ; reçoit le chemin de la base avec `#[Autowire('%app.database_path%')]` ;
- `create()` :
  - crée une connexion avec `new PDO('sqlite:' . $dbPath)` ;
  - configure PDO avec `$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)` ;
  - exécute une requête SQL `CREATE TABLE IF NOT EXISTS persons (...)` en heredoc ;
  - entoure l’exécution d’un `try/catch (PDOException $e)` ;
  - prépare `$message` et `$success` puis rend le template avec ces variables ;
- structure SQL de `persons` (SQLite) :

  ```sql
  CREATE TABLE IF NOT EXISTS persons (
      id INTEGER PRIMARY KEY,
      username VARCHAR(255) UNIQUE,
      name VARCHAR(255),
      email VARCHAR(255) UNIQUE,
      enable BOOLEAN,
      birthdate DATETIME,
      address TEXT
  );
  ```

- route YAML dans `config/routes.yaml` :

  ```yaml
  ex00_create:
      path: /ex00/create
      controller: App\Controller\Ex00Controller::create
  ```

  On utilise donc **les deux méthodes** de déclaration de routes :
  - attribut `#[Route]` pour `/ex00` ;
  - fichier YAML pour `/ex00/create`.

- template :
  - `templates/base.html.twig` : structure HTML avec `<!DOCTYPE html>`, `html`, `head`, `body` et bloc `content` ;
  - `templates/ex00/index.html.twig` : titre, formulaire GET avec bouton **Create Table** vers `path('ex00_create')`, affichage conditionnel du message ;
- la base SQLite est créée dans `var/data.db` au premier accès ; `var/` n’est pas versionné ;
- le bouton envoie une requête `GET /ex00/create` ; `create()` crée la table (ou ne fait rien si elle existe déjà grâce à `IF NOT EXISTS`) et affiche le message de succès/erreur.

### Lancer le serveur et tester

```sh
cd day_6/ex00
symfony server:start -d --port=8000 --no-tls
symfony server:status
```

Si le serveur est dans une VM et le navigateur sur l’hôte, ouvrir le tunnel :

```sh
ssh -L 8000:127.0.0.1:8000 mzouhir@127.0.0.1
```

Puis dans le navigateur ou avec `curl` :

```sh
curl -i http://127.0.0.1:8000/ex00
curl -i http://127.0.0.1:8000/ex00/create
curl -i http://127.0.0.1:8000/ex00/create
```

Résultats attendus :

- `/ex00` → **200**, page avec le bouton **Create Table** ;
- `/ex00/create` → **200**, message `Table persons successfully created` ;
- deuxième appel → **200** aussi, aucune erreur grâce à `IF NOT EXISTS` ;
- `/ex00/` et `/ex00/create/` → **301** vers l’URL sans slash final ;
- `/inconnu` → **404** ;
- le fichier `var/data.db` existe après le premier appel.

Vérifier la structure de la table avec PHP/PDO :

```sh
php -r '$p = new PDO("sqlite:var/data.db"); foreach ($p->query("PRAGMA table_info(persons)") as $r) { echo $r["name"]." ".$r["type"].PHP_EOL; }'
```

Colonnes attendues : `id`, `username`, `name`, `email`, `enable`, `birthdate`, `address`.

Arrêter le serveur :

```sh
symfony server:stop
```

### Notions à réviser

- base de données, table, ligne, colonne ;
- SQL : `CREATE TABLE`, types (`INTEGER`, `VARCHAR`, `BOOLEAN`, `DATETIME`, `TEXT`), contraintes `PRIMARY KEY`, `UNIQUE` ;
- `CREATE TABLE IF NOT EXISTS` : évite l’erreur si la table existe déjà ;
- SQLite : base dans un fichier, DSN `sqlite:/chemin/du/fichier.db` ;
- PDO :
  - `new PDO($dsn)` ;
  - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` ;
  - `exec()` pour `CREATE`, `INSERT`, `UPDATE`, `DELETE` ;
  - `query()` pour un `SELECT` simple ;
  - `prepare()` / `execute()` pour les requêtes paramétrées (protection contre les injections SQL) ;
  - `PDOException` et `$e->getMessage()` ;
- Symfony :
  - paramètre `config/services.yaml` et `%kernel.project_dir%` ;
  - `#[Autowire('%app.database_path%')]` ;
  - route par attribut vs route déclarée en YAML ;
  - Twig : `path('nom_route')` et affichage conditionnel `{% if message is defined %}`.

---

## Suite du Day 6

Les exercices suivants (ex01 → ex14) seront ajoutés dans ce README au fur et à mesure : Doctrine ORM, formulaires, CRUD SQL/ORM, relations, migrations, jointures et injection SQL.
