# Day 3 — Programmation orientée objet en PHP

## Objectif du day

Mettre en pratique la POO PHP à travers la construction d’un moteur de templates et d’un constructeur d’éléments HTML :

- classes et objets ;
- constructeurs et propriétés ;
- visibilité `public` / `private` / `protected` ;
- méthodes, getters ;
- héritage ;
- réflexion (`ReflectionClass`) ;
- composition ;
- récursivité ;
- exceptions personnalisées ;
- validation d’une structure HTML.

## Prérequis

- PHP CLI (`php -v`) ;
- aucun serveur web nécessaire : les scripts s’exécutent en ligne de commande et génèrent des fichiers HTML.

---

## ex00 — `TemplateEngine` : remplacement de placeholders

**Fichiers :** `day_3/ex00/TemplateEngine.php`, `index.php`, `book_description.html`, `book.html`

### Ce qui a été fait

La classe `TemplateEngine` lit un template HTML (`book_description.html`) contenant des placeholders `{nom}`, `{auteur}`, `{description}`, `{prix}`, remplace ces placeholders avec les valeurs d’un tableau associatif grâce à `strtr()`, puis écrit le résultat dans `book.html`.

`index.php` instancie le moteur et génère le fichier.

### Commande

```sh
php day_3/ex00/index.php
```

Résultat : `book.html` est créé avec les valeurs de *American Psycho*.

### Notions

- classe et méthode ;
- tableau associatif de paramètres ;
- `strtr()` pour remplacer plusieurs chaînes en une fois ;
- `file_get_contents()` / `file_put_contents()` ;
- placeholder `{cle}`.

---

## ex01 — classe `Text` + génération HTML

**Fichiers :** `day_3/ex01/Text.php`, `TemplateEngine.php`, `index.php`, `text.html`

### Ce qui a été fait

- Classe `Text` avec :
  - `__construct($strings)` qui initialise un tableau de chaînes ;
  - `append($string)` qui ajoute une ligne avec `$this->strings[] = $string` ;
  - `readData()` qui retourne chaque ligne entourée de `<p>...</p>`.
- `TemplateEngine::createFile($fileName, Text $text)` génère une page HTML complète contenant le résultat de `readData()`.

### Commande

```sh
php day_3/ex01/index.php
```

Résultat : `text.html` est créé avec trois paragraphes.

### Notions

- constructeur `__construct` ;
- `$this` pour accéder aux propriétés et méthodes de l’objet ;
- `$this->strings[] = ...` pour ajouter à un tableau ;
- type-hint d’un paramètre de méthode (`Text $text`) ;
- composition : `TemplateEngine` reçoit un objet `Text`.

---

## ex02 — héritage et réflexion

**Fichiers :** `day_3/ex02/HotBeverage.php`, `Coffee.php`, `Tea.php`, `TemplateEngine.php`, `index.php`, `template.html`, `Coffee.html`, `Tea.html`

### Ce qui a été fait

- `HotBeverage` : classe mère avec propriétés `protected` (`nom`, `price`, `resistance`) et getters (`getNom()`, `getPrice()`, `getResistance()`).
- `Coffee` et `Tea` : classes filles qui héritent de `HotBeverage`, définissent leurs valeurs dans leur constructeur et ajoutent `getDescription()` / `getComment()`.
- `TemplateEngine` utilise `ReflectionClass` sur l’objet reçu pour lister ses propriétés, retrouver les getters associés (`get` + nom de propriété), remplacer les placeholders du template et écrire `Coffee.html` / `Tea.html`.

### Commande

```sh
php day_3/ex02/index.php
```

Résultat : `Coffee.html` et `Tea.html` sont générés.

### Notions

- héritage `extends` ;
- `protected` : accessible dans la classe et ses filles ;
- constructeur de la classe fille ;
- `ReflectionClass` et `getProperties()` ;
- `method_exists()` et appel dynamique `$objet->$getter()` ;
- `ucfirst()` pour construire le nom du getter.

---

## ex03 — constructeur d’éléments HTML `Elem`

**Fichiers :** `day_3/ex03/Elem.php`, `TemplateEngine.php`, `index.php`, `page.html`

### Ce qui a été fait

Classe `Elem` qui représente un élément HTML :

- liste blanche `ALLOWED` des balises autorisées ;
- liste `VOID` des balises auto-fermantes (`meta`, `img`, `hr`, `br`) ;
- constructeur `__construct($element, $content = null)` qui vérifie que la balise est autorisée ;
- `pushElement(Elem $child)` pour ajouter un enfant ;
- `getHTML()` qui génère récursivement `<balise>contenu</balise>` (ou `<balise>` pour les balises void).

`TemplateEngine` prend un `Elem` et écrit son HTML dans un fichier.

### Commande

```sh
php day_3/ex03/index.php
```

Résultat : `page.html` contient l’arbre HTML généré (`html > head > title` et `body > h1 + p`).

### Notions

- liste blanche de balises ;
- `in_array(..., true)` ;
- composition d’objets (`Elem` contient d’autres `Elem`) ;
- récursivité dans `getHTML()` ;
- `instanceof` pour distinguer un enfant `Elem` d’un simple texte ;
- balises void.

---

## ex04 — exception personnalisée et attributs HTML

**Fichiers :** `day_3/ex04/MyException.php`, `Elem.php`, `TemplateEngine.php`, `index.php`, `page.html`, `table.html`

### Ce qui a été fait

- `MyException extends Exception` : exception personnalisée.
- `Elem` lève `MyException` si la balise n’est pas autorisée.
- Ajout de la gestion des attributs HTML : constructeur `__construct($element, $content = null, $attributes = [])`, rendu avec échappement via `htmlspecialchars()`.
- Extension de la liste blanche aux balises `table`, `tr`, `th`, `td`, `ul`, `li`, `ol`.
- `index.php` teste une balise interdite (`lol`) dans un `try/catch`, génère `page.html` et un exemple de tableau/listes dans `table.html`.

### Commande

```sh
php day_3/ex04/index.php
```

Résultat : l’exception est interceptée, puis `page.html` et `table.html` sont créés.

### Notions

- `extends Exception` ;
- `throw` et `try` / `catch` ;
- attributs HTML rendus dynamiquement ;
- `htmlspecialchars()` pour échapper les valeurs d’attributs ;
- listes autorisées et balises void.

---

## ex05 — validation d’une page HTML

**Fichiers :** `day_3/ex05/Elem.php`, `MyException.php`, `TemplateEngine.php`, `index.php`, `test_valid.php`

### Ce qui a été fait

Ajout de méthodes de validation dans `Elem` :

- `validPage()` vérifie que la racine est `html` ;
- `isValid()` (privée) vérifie récursivement les règles :
  - `html` doit avoir exactement 2 enfants : `head` puis `body` ;
  - `head` doit contenir exactement un `title` et un `meta` avec `charset` ;
  - `p` ne peut pas contenir d’élément enfant ;
  - `table` ne contient que des `tr` ;
  - `tr` ne contient que des `th` ou `td` ;
  - `ul` / `ol` ne contiennent que des `li` ;
  - chaque enfant `Elem` doit lui-même être valide.

Le fichier `test_valid.php` exécute une série de tests et affiche `OK` ou `FAIL`.

### Commandes

```sh
php day_3/ex05/test_valid.php
php day_3/ex05/index.php
```

Résultat attendu pour les tests : tous les cas sont `OK`.

### Notions

- validation récursive d’un arbre d’objets ;
- `switch` ;
- `array_values()` ;
- contrôle des types avec `instanceof` ;
- tests manuels avec fonctions d’aide (`check()`, `makeHead()`, `makePage()`).

---

## Récapitulatif des commandes

```sh
php day_3/ex00/index.php
php day_3/ex01/index.php
php day_3/ex02/index.php
php day_3/ex03/index.php
php day_3/ex04/index.php
php day_3/ex05/test_valid.php
```

Les fichiers HTML générés peuvent ensuite être ouverts dans un navigateur.

## Notions clés à réviser

- `class`, `__construct`, `$this`, `public` / `private` / `protected` ;
- héritage et getters ;
- `ReflectionClass` ;
- composition, `instanceof`, récursivité ;
- `strtr()` et placeholders ;
- exceptions : `extends Exception`, `throw`, `try` / `catch` ;
- échappement HTML avec `htmlspecialchars()` ;
- validation d’une structure HTML.
