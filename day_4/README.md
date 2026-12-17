# Day 4 — Composer

## Objectif du day

Apprendre à gérer les dépendances PHP avec Composer :

- installer Composer ;
- écrire et comprendre les contraintes de versions ;
- utiliser `composer.json` et `composer.lock` ;
- comprendre `composer install` vs `composer update` ;
- installer une dépendance de développement (`require-dev`) ;
- comprendre le versionnage et la reproductibilité des installations.

## Prérequis

- PHP CLI ;
- accès réseau pour télécharger les paquets ;
- Composer installé (voir ex00).

---

## ex00 — installer Composer

**Fichier :** `day_4/ex00/install_composer.sh`

### Ce qui a été fait

Script Bash qui :

1. crée `~/.local/bin` ;
2. télécharge l’installeur Composer avec `curl` et l’exécute avec `php` ;
3. installe le binaire `composer` dans `~/.local/bin` ;
4. exporte `~/.local/bin` dans le `PATH` du script ;
5. affiche la version installée.

```sh
#!/bin/bash
# Installe Composer et affiche sa version.
mkdir -p "$HOME/.local/bin"
curl -sS https://getcomposer.org/installer | php -- --install-dir="$HOME/.local/bin" --filename=composer
export PATH="$HOME/.local/bin:$PATH"
composer --version 2>/dev/null | head -n 1
```

### Comment l’utiliser

```sh
bash day_4/ex00/install_composer.sh
```

Ensuite, si `composer` n’est pas trouvé dans ton terminal, ajoute `~/.local/bin` au `PATH` de ton shell (ou utilise `~/.local/bin/composer` directement).

> Le dépôt contient aussi `day_4/composer.json` et `day_4/composer.lock` : ce sont des fichiers fournis avec le sujet, à ne pas confondre avec les exercices.

---

## ex01 — contraintes de versions de Monolog

**Dossiers :** `day_4/ex01/01`, `02`, `03`, `04`, `05`

Chaque sous-dossier contient un `composer.json` et un `composer.lock` généré par Composer pour une contrainte de version différente sur `monolog/monolog`.

| Dossier | Contrainte dans `composer.json` | Version résolue |
|---|---|---|
| `01` | `2.3.0` | `2.3.0` |
| `02` | `>2.2.0 <=2.3.5` | `2.3.5` |
| `03` | `>2.1.0 <2.2.0` | `2.1.1` |
| `04` | `>=2.9.0 <2.9.2` | `2.9.1` |
| `05` | `>2.0.0 <2.3.5` | `2.3.4` |

### Comment vérifier

```sh
cd day_4/ex01/01
composer install          # installe les versions du lock
composer show monolog/monolog
```

Pour observer la résolution d’une contrainte à partir de zéro (dans un dossier de test sans lock, ou après suppression du lock) :

```sh
composer update
```

### Notions

- version exacte : `2.3.0` ;
- contraintes avec opérateurs : `>`, `>=`, `<`, `<=` ;
- une contrainte peut être une plage (intervalle) ou une version exacte ;
- `composer.lock` enregistre la version exacte finalement choisie.

---

## ex02 — PHPUnit en dépendance de développement

**Fichiers :** `day_4/ex02/composer.json`, `composer.lock`, `install_phpunit.sh`, `.gitignore`

### Ce qui a été fait

Installation de PHPUnit uniquement en dépendance de développement avec :

```sh
composer require --dev phpunit/phpunit:^10.5 --no-interaction
```

Le script `install_phpunit.sh` se place dans son propre dossier, lance cette commande et affiche la version de PHPUnit :

```sh
#!/bin/bash

cd "$(dirname "$0")"
composer require --dev phpunit/phpunit:^10.5 --no-interaction
vendor/bin/phpunit --version | head -n 1
```

PHPUnit installé : version `10.5.x` (10.5.67 lors de la validation).  
Le dossier `vendor/` est ignoré par `.gitignore`.

### Commandes

```sh
bash day_4/ex02/install_phpunit.sh

# après installation :
cd day_4/ex02
vendor/bin/phpunit --version
```

Pour vérifier qu’une dépendance de développement n’est pas installée en production :

```sh
composer install --no-dev
```

### Notions

- `require-dev` : paquets utiles au développement et aux tests, pas en production ;
- `--dev` dans `composer require` ;
- `vendor/bin/` : binaires des paquets installés ;
- `composer install --no-dev` ;
- `vendor/` ne se versionne pas : il est régénérable avec `composer install`.

---

## ex03 — `composer install` vs `composer update`

**Fichiers :** `day_4/ex03/01/`, `day_4/ex03/02/`, `day_4/ex03/README.md`

Le sujet fournit un projet avec les dépendances `openai-php/client`, `symfony/http-client` et `nyholm/psr7`.

### Dossier `01` — `composer install`

- source des versions : `composer.lock` ;
- le lock n’est pas modifié ;
- versions installées :
  - `nyholm/psr7` 1.8.2
  - `openai-php/client` 0.10.2
  - `symfony/http-client` 7.1.6

```sh
cd day_4/ex03/01
composer install
```

### Dossier `02` — `composer update`

- source des versions : `composer.json` ;
- le lock est recalculé/réécrit ;
- versions installées :
  - `nyholm/psr7` 1.8.3
  - `openai-php/client` 0.10.3
  - `symfony/http-client` 7.4.26

```sh
cd day_4/ex03/02
composer update --no-blocking
```

> `--no-blocking` a été utilisé uniquement pour cet exercice d’observation : un avis de sécurité concerne `openai-php/client` 0.10.2 et 0.10.3, et la contrainte `^0.10.2` n’autorise pas de version non vulnérable. En production, on ne contourne pas un blocage de sécurité de cette façon.

### Différence essentielle

- `composer install` → installe **exactement** ce qui est figé dans `composer.lock` (installation reproductible) ;
- `composer update` → résout les contraintes de `composer.json` et installe les dernières versions compatibles, puis met à jour `composer.lock`.

Le détail de l’exercice est aussi dans `day_4/ex03/README.md`.

---

## Commandes utiles de Composer

```sh
composer --version
composer init
composer require vendor/package
composer require --dev vendor/package
composer install
composer install --no-dev
composer update
composer show
composer show vendor/package
```

## Notions clés à réviser

- `composer.json` : dépendances, contraintes, `require-dev`, `autoload`, `scripts` ;
- `composer.lock` : versions exactes verrouillées ;
- sémantique des contraintes (`2.3.0`, `>`, `>=`, `<`, `<=`, `^`, `~`) ;
- `composer install` vs `composer update` ;
- `vendor/` : dépendances générées, non versionnées ;
- rôle des dépendances de développement et de `--no-dev`.
