# Day 5 — Bases de Symfony

## Objectif du day

Découvrir le framework Symfony en construisant quatre petites applications :

- projet Symfony avec Composer et Flex ;
- front controller, Kernel, routage par attributs ;
- contrôleur et objet `Response` ;
- Twig et héritage de templates ;
- formulaire Symfony, validation serveur et configuration ;
- génération dynamique de HTML avec Twig.

## Prérequis

- PHP 8.2+ (testé avec PHP 8.4.28) ;
- extensions PHP nécessaires à Symfony (dont `ctype`, `iconv`, etc.) ;
- Composer ;
- CLI Symfony (`symfony`) pour lancer le serveur local ;
- si le projet tourne dans une VM consultée depuis l’hôte : un tunnel SSH pour le port 8000.

## Structure du day

Chaque exercice est une **application Symfony 7.4 LTS autonome** dans son dossier :

```text
day_5/
├── ex00/   # squelette minimal, route /e00/firstpage
├── ex01/   # Twig, pages et articles
├── ex02/   # formulaire, validation, fichier de notes
└── ex03/   # tableau dynamique de nuances de couleurs
```

Les dossiers `vendor/` et `var/` ne sont pas versionnés : il faut les régénérer après un clone.

---

## Installation et lancement communs

Depuis la racine du dépôt, dans le dossier de l’exercice choisi :

```sh
cd day_5/ex00    # ou ex01, ex02, ex03
composer install
php bin/console about
```

`composer install` lit `composer.lock` et recrée `vendor/` avec les versions exactes.

### Lancer le serveur Symfony

Toujours depuis le dossier de l’exercice :

```sh
symfony server:start -d --port=8000 --no-tls
symfony server:status
```

- `-d` : lance le serveur en arrière-plan ;
- `--port=8000` : port d’écoute ;
- `--no-tls` : HTTP simple, sans certificat auto-signé.

Arrêter le serveur :

```sh
symfony server:stop
```

Si la CLI Symfony n’est pas installée :

```sh
curl -sS https://get.symfony.com/cli/installer | bash
sudo mv ~/.symfony5/bin/symfony /usr/local/bin/symfony
```

### Accès depuis l’hôte (VM)

Le serveur écoute sur `127.0.0.1:8000` **dans la VM**. Depuis un terminal de l’hôte, ouvrir un tunnel :

```sh
ssh -L 8000:127.0.0.1:8000 mzouhir@127.0.0.1
```

(si la config SSH n’est pas utilisée : `ssh -p 2222 -L 8000:127.0.0.1:8000 mzouhir@127.0.0.1`)

Laisser ce terminal ouvert, puis ouvrir dans le navigateur de l’hôte :

```text
http://127.0.0.1:8000/...
```

### Vérifications utiles

```sh
php bin/console debug:router
php bin/console lint:twig templates
curl -i http://127.0.0.1:8000/...
```

Symfony redirige automatiquement la variante avec slash final vers l’URL canonique avec un **301** ; les URLs non déclarées renvoient **404**.

---

## ex00 — Première page Symfony

**Projet :** `day_5/ex00`

### Ce qui a été fait

- Projet Symfony squelette minimal 7.4 LTS créé avec Composer ;
- un contrôleur `src/Controller/Ex00Controller.php` ;
- deux routes sur la même méthode pour `/e00/firstpage` et `/e00/firstpage/` ;
- la méthode retourne directement une `Response` avec le corps exact `Hello world!`, sans template Twig.

### URL à tester

```text
/e00/firstpage
```

### Tests

```sh
cd day_5/ex00
symfony server:start -d --port=8000 --no-tls

curl -i http://127.0.0.1:8000/e00/firstpage
curl -i http://127.0.0.1:8000/e00/firstpage/
curl -i http://127.0.0.1:8000/e00/unknown
```

Résultats attendus :

- `/e00/firstpage` → **200** avec `Hello world!` (12 octets, sans HTML autour) ;
- `/e00/firstpage/` → **301** vers `/e00/firstpage` ;
- `/e00/unknown` → **404**.

### Notions

- projet Symfony, front controller `public/index.php`, Kernel ;
- routage par attribut `#[Route]` ;
- contrôleur et `Symfony\Component\HttpFoundation\Response` ;
- noms de routes et import via `config/routes.yaml` ;
- serveur local Symfony CLI et tunnel SSH.

---

## ex01 — Plusieurs pages avec Twig

**Projet :** `day_5/ex01`

### Ce qui a été fait

- installation de `symfony/twig-bundle` ;
- `templates/base.html.twig` : structure HTML commune, header, footer, blocs `title` et `content` ;
- contrôleur `Ex01Controller` avec un tableau de **3 articles** :
  - `cepes`
  - `chanterelles`
  - `morilles`
- route `/e01` (nom `e01_index`) : page principale avec liens vers les articles ;
- route `/e01/{article}` (nom `e01_article`) : page d’un article ;
- template `templates/e01/index.html.twig` : boucle sur les articles et liens générés avec `path('e01_article', {'article': slug})` ;
- template `templates/e01/article.html.twig` : affiche le titre et le contenu de l’article ;
- si l’article demandé n’existe pas (ex. `/e01/wrongurl`), le contrôleur réaffiche la page principale au lieu de renvoyer une 404.

### URLs à tester

```text
/e01
/e01/cepes
/e01/chanterelles
/e01/morilles
/e01/wrongurl
```

### Tests

```sh
cd day_5/ex01
symfony server:start -d --port=8000 --no-tls

curl -i http://127.0.0.1:8000/e01
curl -i http://127.0.0.1:8000/e01/cepes
curl -i http://127.0.0.1:8000/e01/wrongurl
curl -i http://127.0.0.1:8000/inconnu
```

Résultats attendus :

- `/e01` → **200** avec les 3 liens ;
- `/e01/cepes` → **200** avec titre + contenu + header/footer ;
- `/e01/wrongurl` → **200** avec la page principale et ses liens ;
- `/inconnu` → **404**.

### Notions

- Twig : `{{ ... }}`, `{% ... %}`, `{# ... #}` ;
- héritage : `{% extends 'base.html.twig' %}`, `{% block content %}` ;
- boucle sur clé/valeur : `{% for slug, article in articles %}` ;
- fonction Twig `path('nom_route', {'param': valeur})` ;
- `AbstractController` et `$this->render()` ;
- paramètre de route `{article}` et argument `string $article` ;
- routes et noms de routes.

---

## ex02 — Formulaire, validation et fichier de notes

**Projet :** `day_5/ex02`

### Ce qui a été fait

- installation de `symfony/form` et `symfony/validator` ;
- formulaire Symfony sur `/e02` (nom de route `e02_index`) construit avec `createFormBuilder()` :
  - champ `message` de type `TextType`, label `Message`, contrainte serveur `NotBlank` ;
  - champ `includeTimestamp` de type `ChoiceType`, label `Include timestamp`, choix `Yes` / `No` ;
  - bouton `submit` de type `SubmitType`, label `Envoyer` ;
- rendu Twig via `form_start`, `form_row`, `form_end` ;
- gestion de la requête avec `$form->handleRequest($request)` ;
- si `$form->isSubmitted() && $form->isValid()` :
  - récupération des données avec `$form->getData()` ;
  - si `includeTimestamp === 'Yes'`, ajout de la date/heure courante (`Y-m-d H:i:s`) au message ;
  - écriture d’une ligne dans le fichier configuré avec `file_put_contents(..., FILE_APPEND)` ;
  - mémorisation de la ligne dans `$lastLine` ;
- affichage de la dernière ligne ajoutée sous le formulaire si elle n’est pas `null` ;
- en cas d’erreur de validation : message d’erreur affiché, aucune écriture, valeurs saisies conservées ;
- configuration :
  - `config/services.yaml` contient `parameters: e02.file_name: 'notes.txt'` ;
  - injection dans le contrôleur avec `#[Autowire('%e02.file_name%')]` et `#[Autowire('%kernel.project_dir%')]` ;
  - le fichier est créé à la racine du projet (`day_5/ex02/notes.txt`), à côté de `composer.json` et `composer.lock` ;
  - `notes.txt` n’est pas versionné : il est généré à la première écriture.

### URL à tester

```text
/e02
```

### Tests dans le navigateur

```sh
cd day_5/ex02
symfony server:start -d --port=8000 --no-tls
```

1. ouvrir `http://127.0.0.1:8000/e02` ;
2. soumettre un message avec **No** :
   - une ligne contenant uniquement le message est ajoutée dans `notes.txt` ;
   - le formulaire conserve le message et `No` ;
   - la ligne apparaît sous le formulaire ;
3. soumettre un message avec **Yes** :
   - une nouvelle ligne (message + date/heure) est ajoutée sans écraser la précédente ;
4. soumettre uniquement des espaces :
   - erreur `NotBlank` affichée ;
   - aucune ligne ajoutée ;
   - le formulaire conserve les valeurs.

Vérifier le fichier :

```sh
cat day_5/ex02/notes.txt
```

> Un formulaire soumis mais invalide renvoie HTTP **422** dans Symfony ; c’est normal, la page d’erreur est rendue avec le message de validation.

### Notions

- composant Form : `TextType`, `ChoiceType`, `SubmitType`, `createFormBuilder()` ;
- rendu Twig : `form_start`, `form_row`, `form_end` ;
- `handleRequest`, `isSubmitted`, `isValid` ;
- contraintes Validator : `NotBlank`, option `message` ;
- conservation automatique des valeurs et affichage des erreurs ;
- paramètres de configuration `config/services.yaml` et `%...%` ;
- `#[Autowire]` et `%kernel.project_dir%` ;
- `file_put_contents`, `FILE_APPEND`, `PHP_EOL`, création automatique du fichier ;
- `$form->getData()` et choix Yes/No.

---

## ex03 — Nuances de couleurs dynamiques

**Projet :** `day_5/ex03`

### Ce qui a été fait

- route `/e03` (nom `e03_index`) dans `Ex03Controller` ;
- paramètre de configuration dans `config/services.yaml` :

  ```yaml
  parameters:
      e03.number_of_colors: 10
  ```

  (valeur actuelle : 10 ; elle peut être changée pour obtenir plus ou moins de lignes) ;
- injection du nombre de lignes avec `#[Autowire('%e03.number_of_colors%')] int $nbColors` ;
- calcul dans le contrôleur de 4 séries de nuances RGB pour :
  - `Black` `(0, 0, 0)` ;
  - `Red` `(255, 0, 0)` ;
  - `Blue` `(0, 0, 255)` ;
  - `Green` `(0, 255, 0)` ;
- pour chaque ligne `i`, ratio `($i + 1) / $nbColors`, interpolation depuis le blanc :
  `nouvelleComposante = 255 - (255 - composanteCible) * ratio` ;
- construction d’un tableau `$rows` de chaînes CSS `rgb(r,g,b)` ;
- passage de `colors` et `rows` au template ;
- `templates/base.html.twig` : header, footer, bloc `content` ;
- `templates/e03/index.html.twig` :
  - `thead` : une ligne de 4 `<th>` générée par une boucle sur `colors` ;
  - `tbody` : une `<tr>` par ligne de `rows`, puis une `<td>` par nuance ;
  - chaque `<td>` a `width: 80px`, `height: 40px`, `background-color: {{ shade }}` et un `&nbsp;` pour conserver ses dimensions ;
- aucun code couleur n’est écrit en dur dans le template.

### URL à tester

```text
/e03
```

### Tests

```sh
cd day_5/ex03
symfony server:start -d --port=8000 --no-tls

curl -i http://127.0.0.1:8000/e03
curl -i http://127.0.0.1:8000/e03/
curl -i http://127.0.0.1:8000/inconnu
```

Vérifier aussi que le nombre de lignes suit le paramètre : modifier `e03.number_of_colors` dans `config/services.yaml` (par exemple 5 puis 10), recharger `/e03` et compter les lignes.

### Notions

- paramètre de configuration et injection `#[Autowire]` ;
- couleurs RGB et interpolation de nuances ;
- `round()`, conversion en chaîne CSS `rgb(...)` ;
- tableaux HTML `table` / `thead` / `tbody` / `tr` / `th` / `td` ;
- boucles Twig imbriquées ;
- styles dynamiques dans un attribut `style` ;
- `&nbsp;` pour conserver la taille d’une cellule vide.

---

## Récapitulatif des commandes

```sh
# Pour chaque exercice (remplacer ex00 par ex01, ex02 ou ex03)
cd day_5/ex00
composer install
symfony server:start -d --port=8000 --no-tls
symfony server:status
symfony server:stop
```

Tests rapides :

```sh
curl -i http://127.0.0.1:8000/e00/firstpage
curl -i http://127.0.0.1:8000/e01
curl -i http://127.0.0.1:8000/e01/cepes
curl -i http://127.0.0.1:8000/e01/wrongurl
curl -i http://127.0.0.1:8000/e02
curl -i http://127.0.0.1:8000/e03
```

## Notions clés à réviser

- arborescence Symfony : `bin/`, `config/`, `public/`, `src/`, `templates/`, `var/`, `vendor/` ;
- front controller `public/index.php`, Kernel, Runtime ;
- contrôleur, `Response`, `AbstractController` ;
- routes par attributs `#[Route]`, paramètres et noms de routes ;
- Twig : syntaxe, héritage, blocs, boucles, `path()` ;
- formulaire Symfony, validation serveur et gestion POST/GET ;
- paramètres `config/services.yaml` et `#[Autowire]` ;
- serveur Symfony CLI, tunnel SSH et redirection du slash final ;
- écriture de fichier avec `file_put_contents` / `FILE_APPEND` ;
- génération dynamique de tableaux HTML et calcul de nuances RGB.
