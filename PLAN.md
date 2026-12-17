# Piscine PHP / Symfony — Plan & suivi

> Sujets : `day_1/` → `day_9/` (+ `day_10/` vide)
> Dépôt : `github.com/MehdiZ7/piscine_symphony`
> Démarré le : 2026-12-08
> Objectif : valider les 9 jours, puis attaquer Camagru.

---

## 0. Règle du jeu

1. **Tu codes, je guide.** Pas de solution donnée : indices, questions, relecture.
2. **Un exercice à la fois**, validé par un test avant de passer au suivant.
3. **Comprendre avant de coder** : à quoi ça sert → comment ça marche → comment on le fait → comment on vérifie.
4. **Commits Git réguliers** (le dépôt est le rendu).
5. **Respecter les noms imposés** : dossier `exNN/`, nom de fichier exact, sinon 0 à l'exercice.

Légende : `- [ ]` à faire · `- [x]` fait · 🟡 en cours · 🔴 bloqué

---

## 1. Environnement (Day 0)

Constaté le 2026-12-08 :
- PHP **8.5.13** CLI ; extensions présentes : `ctype curl iconv mbstring openssl PDO pdo_sqlite xml`.
- Manquent pour la suite : `pdo_mysql`, `intl`, `zip`, `gd` (surtout à partir du day 5/6).
- **Composer absent**, **Symfony absent** (nécessaires au day 4/5).
- Outils VM présents : `qemu`, `virt-manager`, `VBoxManage`, `vagrant`.
- `day_10/` est vide → sujet manquant à récupérer.

À faire :
- [ ] VM + dossier partagé entre hôte et VM (règle commune du sujet)
- [ ] Commit initial du dépôt (sujets + annexes `d00/d01/d02.tar.gz`)
- [ ] Installer Composer (avant le day 4)
- [ ] Ajouter les extensions PHP nécessaires (avant le day 5/6)

**Convention de dossiers** : `day_N/exNN/…` dans ce dépôt unique.
(Ainsi `day_1/ex00/myawesomescript.sh`. À vérifier si l'école attend un dépôt par jour.)

---

## 2. Programme des 9 jours

### Day 1 — Initiation (HTML / CSS / JS / shell) ✅
- [x] **ex00** `myawesomescript.sh` — résoudre une URL bit.ly avec `curl`, `grep`, `cut` uniquement
- [x] **ex01** `cv.html` — CV HTML/CSS sémantique : `title`, `h1`, table (`table/th/tr/td`), `ul`, `ol`, bordures `solid` + `collapse`, cellule bas-droite `#424242`, un style via `<style>` et un via attribut `style`
- [x] **ex02** `form.html` — formulaire HTML5 complet + intégrer `popup.js` **sans le modifier** (bouton `onclick="displayFormContents();"`)
- [x] **ex03** `copy.html` — reproduire `page.png` avec `style.css` fourni **non modifiable**, HTML sémantique
- [x] **ex04** `snippets.html` — importer `file1.js` → `file4.js` sans les modifier, pop-up correct (ordre/encodage)
- [x] **ex05** `index.html` + assets — réparer jusqu'à **0 erreur / 0 warning** au validateur W3C

**Validation :** `./myawesomescript.sh bit.ly/1O72s3U` → `http://42.fr/` ; pages valides ; pop-up ex02/ex04 fonctionnels.

### Day 2 — Bases de PHP ✅
- [x] **ex00** `var.php` — 4 variables, sortie avec `gettype()`, types non codés en dur
- [ ] **ex01** `csv.php` — lire `ex01.txt`, afficher une valeur par ligne
- [x] **ex02** `array2hash.php` — tableau de tableaux → hash `age => name`
- [x] **ex03** `array2hash_sorted.php` — hash `name => age` trié alphabétique inverse
- [x] **ex04** `capital_city_from.php` — état → capitale, sinon `"Unknown"`
- [x] **ex05** `search_by_states.php` — gérer états et capitales, messages exacts
- [x] **ex06** `mendeleiev.php` — lire `ex06.txt` et générer `mendeleiev.html` (table, `h4`, `ul`, cellules vides)

**Validation :** chaque script lancé en CLI produit exactement la sortie des exemples.

### Day 3 — POO ✅
- [x] **ex00** `TemplateEngine.php` + `index.php` — remplacer `{param}` depuis `book_description.html`
- [x] **ex01** + `Text.php` — classe `Text` (`__construct`, `append`, `readData` en `<p>`), `createFile($fileName, $text)`
- [x] **ex02** + `HotBeverage/Coffee/Tea.php` — getters, héritage, `ReflectionClass`, template `template.html`
- [x] **ex03** + `Elem.php` — builder de balises autorisées, `pushElement`, `getHTML`
- [x] **ex04** + `MyException.php` — exception sur balise inconnue, attributs, `table/tr/th/td/ul/ol/li`
- [x] **ex05** — `validPage()` : règles de structure HTML, tests fournis

**Validation :** les exemples des sujets produisent le HTML attendu ; les exceptions se déclenchent.

### Day 4 — Composer ✅
- [x] **ex00** Composer installé globalement
- [x] **ex01** 5 `composer.json` avec les contraintes de versions de Monolog
- [x] **ex02** PHPUnit en `require-dev` (LTS)
- [x] **ex03** `composer install` vs `composer update` (dossier + fichiers modifiés)

**Validation :** `composer show` / `composer.lock` cohérents avec chaque contrainte.

### Day 5 — Bases de Symfony ✅
- [x] **ex00** `/e00/firstpage` → `Hello world!` sans template, `Response`
- [x] **ex01** `/e01` + `/e01/{article}` + 3 articles, `base.html.twig`, header/footer, URL inconnue → accueil
- [x] **ex02** `/e02` formulaire (message + timestamp oui/non), écriture fichier configurable, validation serveur, mémorisation
- [x] **ex03** `/e03` nuances de couleurs, nombre configurable dans `services.yml`, généré en Twig

**Validation :** routes sans slash final aussi, 404 sur routes inconnues, formulaires validés serveur.

### Day 6 — SQL & ORM (14 exos)
- [x] **ex00** table SQL (`persons`) + route + messages
- [ ] **ex01** même table via entité Doctrine
- [ ] **ex02** insert/read SQL + formulaire
- [ ] **ex03** insert/read ORM + validation
- [ ] **ex04** delete SQL avec condition
- [ ] **ex05** delete ORM
- [ ] **ex06** update SQL
- [ ] **ex07** update ORM
- [ ] **ex08** altération + relations SQL (1-1, 1-N)
- [ ] **ex09** altération + relations ORM (migrations)
- [ ] **ex10** insertion depuis un fichier (SQL + ORM)
- [ ] **ex11** SQL JOIN + filtre + tri + validations
- [ ] **ex12** ORM JOIN + filtre + tri
- [ ] **ex13** CRUD complet ORM (`Employee` + manager)
- [ ] **ex14** injection SQL fonctionnelle (démonstration)

**Validation :** CRUD complet dans les deux modes ; requêtes préparées comprises via ex14.

### Day 7 — Sécurité Symfony (7 exos)
- [ ] **ex01** register/login depuis la BDD + accueil
- [ ] **ex02** rôle admin + liste/suppression d'utilisateurs (pas soi-même)
- [ ] **ex03** posts (titre, contenu, date, auteur) + liste + détail protégé
- [ ] **ex04** sessions anonymes 1 min + nom aléatoire + temps depuis la dernière requête
- [ ] **ex05** votes like/dislike uniques + réputation
- [ ] **ex06** édition de post + trace du dernier éditeur
- [ ] **ex07** privilèges par réputation + fixtures

**Validation :** un utilisateur ne peut voter qu'une fois ; droits vérifiés côté serveur.

### Day 8 — Symfony avancé
- [ ] **ex00** application propre, 404 sur `/`
- [ ] **ex01** config `d07` (`number` requis, `enable` optionnel), controller `/ex01`
- [ ] **ex02** traductions en/fr + route `/{_locale}/ex02/{count}`
- [ ] **ex03** extension Twig + service injecté (`uppercaseWords`, `countNumbers`)
- [ ] **ex04** tests unitaires PHPUnit (≥ 3 asserts par fonction)

**Validation :** `phpunit` vert ; traductions correctes selon la locale.

### Day 9 — SPA / AJAX / WebSockets
- [ ] **ex00** entité `Post` + `created` via événements Doctrine
- [ ] **ex01** login + création de post en AJAX
- [ ] **ex02** liste des posts mise à jour en AJAX + titre unique
- [ ] **ex03** détail + suppression en AJAX (connecté uniquement)
- [ ] **ex04** serveur WebSocket port 8080, liste synchronisée entre fenêtres

**Validation :** aucune page ne se recharge ; erreurs affichées proprement.

---

## 3. Journal de progression

| Date | Jour | Ce qui a été fait | Notes |
|---|---|---|---|
| 2026-12-08 | 0 | Inventaire des sujets/annexes, constat environnement, création du plan | Composer et extensions manquants |
| 2026-12-09 | 1 | ex00 → ex05 validés, W3C 0 erreur / 0 warning | Day 1 terminé |
| 2026-12-09 | 2 | ex00 `var.php` validé, sortie identique à l'attendu | `gettype()` utilisé |
| 2026-12-09 | 2 | ex01 `csv.php` et ex02 `array2hash.php` validés | `str_getcsv`, hash `age => name` |
| 2026-12-09 | 2 | ex03 `array2hash_sorted.php` validé | `krsort` + `SORT_STRING` |
| 2026-12-09 | 2 | ex04 `capital_city_from.php` validé | `isset` + `global` |
| 2026-12-09 | 2 | ex05 `search_by_states.php` validé | `array_search`, messages exacts |
| 2026-12-09 | 2 | ex06 `mendeleiev.php` validé, HTML généré valide | Day 2 terminé |
| 2026-12-10 | 3 | ex00 `TemplateEngine` validé | `strtr`, `file_get_contents`/`file_put_contents` |
| 2026-12-10 | 3 | ex01 `Text` + composition validés | constructeur, `$this`, `[]`, type hint |
| 2026-12-10 | 3 | ex02 héritage + réflexion validés | `extends`, `protected`, `ReflectionClass` |
| 2026-12-10 | 3 | ex03 `Elem` + arbre HTML validés | récursivité, `instanceof`, liste blanche |
| 2026-12-10 | 3 | ex04 attributs + `MyException` validés | table/listes, échappement |
| 2026-12-10 | 3 | ex05 `validPage()` + 13 tests validés | Day 3 terminé |
| 2026-12-11 | 4 | ex01 Monolog : 5 contraintes validées | 2.3.0 / 2.3.5 / 2.1.1 / 2.9.1 / 2.3.4 |
| 2026-12-11 | 4 | ex00 script `install_composer.sh` ajouté | Composer 2.11.4, PHP 8.4.28 |
| 2026-12-11 | 4 | ex02 PHPUnit 10.5.67 en `require-dev` | `--no-dev` vérifié |
| 2026-12-11 | 4 | ex03 install vs update validé | Day 4 terminé |
| 2026-12-15 | 5 | ex00 validé : projet Symfony 7.4 LTS, route `/e00/firstpage` → `Hello world!`, 404 sur URL inconnue | Contrôleur + `Response`, serveur Symfony CLI, slash final redirigé (301) |
| 2026-12-16 | 5 | ex01 validé : `/e01`, `/e01/{article}`, 3 articles, catégorie inconnue → page principale | TwigBundle, `base.html.twig` + templates enfants, header/footer, route paramétrée |
| 2026-12-16 | 5 | ex02 validé : formulaire Form (Message + Include timestamp), validation serveur, écriture fichier configurable, dernière ligne affichée | Form + Validator, `handleRequest`/`isValid`, paramètre `services.yaml`, `FILE_APPEND` |
| 2026-12-17 | 5 | ex03 validé : tableau dynamique de nuances (noir, rouge, bleu, vert) avec nombre de lignes configurable | Interpolation RGB côté contrôleur, boucles Twig imbriquées, styles de cellules ; Day 5 terminé |
| 2026-12-17 | 6 | ex00 validé : projet Symfony neuf, SQLite via PDO, table `persons` créée avec `CREATE TABLE IF NOT EXISTS`, page bouton + messages | SQL/PDO, routes attribut + YAML, `app.database_path` |

---

## 4. Conventions Notion — page « Apprendre PHP »

- Organiser la page **par thème**, jamais par exercice.
- Ne garder que les **notions à réviser** : pas d'énoncé, pas d'exigences du sujet,
  pas de code final d'exercice.
- Donner aux thèmes un nom explicite et durable (ex. « Variables et types de données »).
- Ajouter les nouveaux thèmes **à la suite** de la page.
- Relier chaque notion au **concept**, pas à l'exercice qui l'a introduit.
- Exemple appliqué : ex00 du day 2 → thème « Variables et types de données ».

## 5. Conventions Notion — page « Apprendre Symfony »

- Même principe que la page « Apprendre PHP » : organiser **par thème**, notions uniquement.
- Pas d'énoncé, pas d'exigences du sujet, pas de code final d'exercice.
- Noms de thèmes explicites et durables (ex. « Front controller et cycle d'une requête »).
- Ajouter les nouveaux thèmes **à la suite** de la page.
