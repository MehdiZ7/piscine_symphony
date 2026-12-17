# Day 2 — Bases de PHP

## Objectif du day

Apprendre les bases du langage PHP en ligne de commande :

- variables et types ;
- lecture de fichiers et parsing CSV ;
- tableaux associatifs ;
- fonctions ;
- tri de tableaux ;
- variables globales et portée ;
- recherche dans des tableaux ;
- génération de HTML à partir d’un fichier de données.

## Prérequis

- PHP CLI installé (`php -v`) ;
- aucun serveur web nécessaire : tous les exercices s’exécutent en ligne de commande.

Les scripts utilisent `__DIR__` pour retrouver leurs fichiers : tu peux les lancer depuis n’importe quel dossier.

---

## ex00 — `var.php`

**Fichier :** `day_2/ex00/var.php`

### Ce qui a été fait

Déclaration de quatre variables de types différents :

```php
$a = 10;      // integer
$b = "10";    // string
$c = "ten";   // string
$d = 10.0;    // double/float
```

Le script affiche le contenu et le type de chaque variable avec `gettype()`, sans écrire les types en dur.

### Commande

```sh
php day_2/ex00/var.php
```

### Notions

- variables `$nom` ;
- types PHP : `integer`, `string`, `double`, `boolean`, `array`, `NULL` ;
- `gettype()` ;
- interpolation de variables dans une chaîne entre guillemets.

---

## ex01 — `csv.php`

**Fichiers :** `day_2/ex01/csv.php`, `day_2/ex01/ex01.txt`

### Ce qui a été fait

Lecture du fichier `ex01.txt` avec `file_get_contents()`, suppression des espaces/retours à la ligne avec `trim()`, découpage avec `str_getcsv()`, puis affichage d’une valeur par ligne avec `foreach`.

### Commande

```sh
php day_2/ex01/csv.php
```

Sortie attendue :

```text
first
second
third
fourth
```

### Notions

- `file_get_contents()` ;
- `trim()` ;
- `str_getcsv()` ;
- `foreach` sur un tableau indexé.

---

## ex02 — `array2hash.php`

**Fichiers :** `day_2/ex02/array2hash.php`, `day_2/ex02/test02.php`

### Ce qui a été fait

Fonction `array2hash($array)` qui transforme un tableau de lignes `[nom, age]` en tableau associatif `age => nom`.

### Commande

```sh
php day_2/ex02/test02.php
```

Exemple de test :

```php
$array = [["Pierre", "30"], ["Mary", "28"]];
print_r(array2hash($array));
```

Résultat : `[30] => Pierre`, `[28] => Mary`.

### Notions

- création d’un tableau associatif `$result[$key] = $value` ;
- fonction et `return` ;
- parcours de tableau avec `foreach` ;
- `print_r()` pour le débogage.

---

## ex03 — `array2hash_sorted.php`

**Fichiers :** `day_2/ex03/array2hash_sorted.php`, `day_2/ex03/test03.php`

### Ce qui a été fait

Fonction `array2hash_sorted($array)` qui transforme `[nom, age]` en `nom => age`, puis trie le tableau par clé en ordre alphabétique inverse avec `krsort($result, SORT_STRING)`.

### Commande

```sh
php day_2/ex03/test03.php
```

### Notions

- inversion clé/valeur par rapport à l’ex02 ;
- `krsort()` : tri par clé décroissant ;
- `SORT_STRING` pour un tri alphabétique ;
- fonctions de tri PHP.

---

## ex04 — `capital_city_from.php`

**Fichiers :** `day_2/ex04/capital_city_from.php`, `day_2/ex04/test04.php`

### Ce qui a été fait

Deux tableaux globaux :

- `$states` : état → code (`Oregon => OR`) ;
- `$capitals` : code → capitale (`OR => Salem`).

Fonction `capital_city_from($state)` qui retourne la capitale suivie d’un retour à la ligne, ou `"Unknown\n"` si l’état ou le code n’existe pas.

### Commande

```sh
php day_2/ex04/test04.php
```

### Notions

- mot-clé `global` pour accéder à une variable définie hors fonction ;
- `isset()` pour tester l’existence d’une clé ;
- double correspondance état → code → capitale.

---

## ex05 — `search_by_states.php`

**Fichiers :** `day_2/ex05/search_by_states.php`, `day_2/ex05/test05.php`

### Ce qui a été fait

Fonction `search_by_states($str)` qui :

- découpe une chaîne séparée par des virgules avec `str_getcsv()` ;
- nettoie chaque valeur avec `trim()` ;
- si la valeur est un état → affiche `"<capitale> is the capital of <état>."` ;
- si la valeur est une capitale → retrouve l’état associé et affiche la même phrase ;
- sinon affiche `"<valeur> is neither a capital nor a state."`.

### Commande

```sh
php day_2/ex05/test05.php
```

Exemple utilisé : `search_by_states("Oregon, trenton, Topeka, NewJersey")`.

### Notions

- `str_getcsv()` pour découper une liste ;
- `array_search()` pour retrouver une valeur dans un tableau ;
- comparaison stricte `!== false` ;
- `continue` dans une boucle ;
- affichage de messages formatés.

---

## ex06 — `mendeleiev.php`

**Fichiers :** `day_2/ex06/mendeleiev.php`, `ex06.txt`, `mendeleiev.html`

### Ce qui a été fait

Lecture du fichier `ex06.txt` décrivant des éléments chimiques, parsing des lignes :

```text
Hydrogen = position:0, number:1, small: H, molar:1.00794, electron:1
```

Construction d’un tableau HTML représentant le tableau périodique :

- 18 colonnes (positions 0 à 17) ;
- nouvelle ligne à chaque fois qu’un élément revient à la position 0 ;
- cellules vides pour les emplacements sans élément ;
- chaque cellule contient : nom, numéro, symbole, masse molaire, nombre d’électrons ;
- échappement du texte avec `htmlspecialchars()`.

Le script écrit le fichier `mendeleiev.html`.

### Commande

```sh
php day_2/ex06/mendeleiev.php
```

Puis ouvrir `day_2/ex06/mendeleiev.html` dans un navigateur.

### Notions

- lecture de fichier avec `file(..., FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)` ;
- `explode()` et `trim()` pour parser des lignes structurées ;
- tableau de tableaux ;
- construction d’un tableau HTML avec des boucles ;
- `htmlspecialchars()` pour éviter d’injecter du HTML brut.

---

## Récapitulatif des commandes

```sh
cd /chemin/vers/piscine_symphony

php day_2/ex00/var.php
php day_2/ex01/csv.php
php day_2/ex02/test02.php
php day_2/ex03/test03.php
php day_2/ex04/test04.php
php day_2/ex05/test05.php
php day_2/ex06/mendeleiev.php
```

## Notions clés à réviser

- types et `gettype()` ;
- fonctions et portée (`global`) ;
- tableaux indexés et associatifs ;
- `isset()`, `array_search()` ;
- tri `krsort()` et constante `SORT_STRING` ;
- `file_get_contents()`, `file()`, `file_put_contents()` ;
- `str_getcsv()`, `explode()`, `trim()` ;
- génération HTML et `htmlspecialchars()`.
