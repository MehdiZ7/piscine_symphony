# Day 1 — Initiation (HTML, CSS, JavaScript, shell)

## Objectif du day

Découvrir les bases du web côté client et du shell :

- écrire un petit script shell avec `curl`, `grep` et `cut` ;
- structurer une page HTML5 sémantique ;
- styliser une page avec CSS ;
- manipuler un formulaire et du JavaScript ;
- reproduire une maquette fournie ;
- charger plusieurs scripts dans le bon ordre ;
- valider une page HTML au standard W3C.

## Prérequis

- Un navigateur web ;
- `curl` pour l’ex00 ;
- éventuellement Python pour lancer un petit serveur local :
  `python3 -m http.server 8000`.

Pour ouvrir les pages, tu peux :

- soit ouvrir directement le fichier `.html` dans le navigateur (`file://...`) ;
- soit lancer un serveur local depuis `day_1/` :

```sh
cd day_1
python3 -m http.server 8000
```

Puis ouvrir dans le navigateur :

- `http://localhost:8000/ex01/cv.html`
- `http://localhost:8000/ex02/form.html`
- `http://localhost:8000/ex03/copy.html`
- `http://localhost:8000/ex04/snippets.html`
- `http://localhost:8000/ex05/index.html`

---

## ex00 — `myawesomescript.sh`

**Fichier :** `day_1/ex00/myawesomescript.sh`

### Ce qui a été fait

Script shell qui prend une URL en argument, suit la redirection HTTP avec `curl -sI`, récupère l’en-tête `Location` et affiche l’URL de destination.

```sh
curl -sI --max-time 5 "$1" | grep -i "location" | cut -d' ' -f2 | grep -o '[^[:space:]]*'
```

### Comment l’utiliser

```sh
cd day_1/ex00
chmod +x myawesomescript.sh
./myawesomescript.sh bit.ly/1O72s3U
```

Résultat attendu : une URL de destination (par exemple `http://42.fr/`).

### Notions

- `$1` : premier argument du script ;
- pipe `|` : enchaîner la sortie d’une commande dans une autre ;
- `curl -sI` : requête HEAD silencieuse pour lire les en-têtes HTTP ;
- `grep` / `cut` : filtrer et découper du texte ;
- redirection HTTP (`Location`).

---

## ex01 — `cv.html`

**Fichier :** `day_1/ex01/cv.html`

### Ce qui a été fait

Page CV HTML5 sémantique avec :

- `<!DOCTYPE html>`, `<html lang="fr">`, `<head>`, `<main>` ;
- un titre `h1`, des sous-titres `h2` ;
- un tableau avec `table`, `thead`, `tbody`, `tr`, `th`, `td` ;
- des listes `ol` et `ul` ;
- du CSS dans une balise `<style>` et du CSS en attribut `style` :
  - bordures `solid` ;
  - `border-collapse: collapse` sur le tableau ;
  - couleur de bordure `#424242` sur la dernière cellule en bas à droite.

### Comment l’utiliser

Ouvrir `day_1/ex01/cv.html` dans le navigateur.

### Notions

- HTML sémantique ;
- tableaux HTML ;
- sélecteurs CSS (`tr:last-child td:last-child`) ;
- style interne (`<style>`) et style inline (`style="..."`).

---

## ex02 — `form.html` + `popup.js`

**Fichiers :** `day_1/ex02/form.html`, `day_1/ex02/popup.js`

### Ce qui a été fait

Formulaire HTML avec plusieurs types de champs :

- `text`, `number`, `tel`, `email` ;
- `checkbox` ;
- boutons radio (`radio`) ;
- bouton `button` avec `onclick="displayFormContents();"`.

Le fichier `popup.js` fourni n’a pas été modifié : il lit les valeurs du formulaire et les affiche dans une boîte `alert()`.

### Comment l’utiliser

Ouvrir `day_1/ex02/form.html`, remplir les champs, cliquer sur **Run That !**.  
Une popup affiche les valeurs saisies.

### Notions

- attributs `id`, `name`, `for` ;
- labels associés aux champs ;
- lecture des valeurs en JavaScript (`document.getElementById(...).value`) ;
- événement `onclick` ;
- `alert()`.

---

## ex03 — `copy.html` + `style.css`

**Fichiers :** `day_1/ex03/copy.html`, `day_1/ex03/style.css`, `day_1/ex03/page.png`

### Ce qui a été fait

Reproduction d’une maquette (`page.png`) en HTML/CSS en utilisant le fichier `style.css` fourni sans le modifier.

La page contient :

- une liste de compétences ;
- des éléments `<progress>` pour représenter les barres de progression ;
- une structure HTML sémantique.

### Comment l’utiliser

Ouvrir `day_1/ex03/copy.html` dans le navigateur et comparer visuellement avec `page.png`.

### Notions

- HTML sémantique et CSS fourni ;
- éléments `progress`, attributs `value` / `max` ;
- attributs de données `data-*` ;
- intégration d’une feuille de style externe via `<link rel="stylesheet">`.

---

## ex04 — `snippets.html` + `file1.js` … `file4.js`

**Fichiers :** `day_1/ex04/snippets.html`, `file1.js`, `file2.js`, `file3.js`, `file4.js`

### Ce qui a été fait

Chargement des fichiers JavaScript dans un ordre précis pour que la chaîne d’appels fonctionne :

1. `file3.js` définit `whale()` ;
2. `file1.js` définit `unicorn()` ;
3. `file4.js` définit `puffin()` qui affiche `Exercice réussi!` ;
4. `file2.js` définit `cat()` puis appelle `cat()`.

Chaîne d’appels : `cat()` → `whale()` → `unicorn()` → `puffin()` → `alert("Exercice réussi!")`.

### Comment l’utiliser

Ouvrir `day_1/ex04/snippets.html` dans le navigateur.  
Une alerte **Exercice réussi!** doit s’afficher.

### Notions

- `<script src="...">` ;
- ordre de chargement des scripts ;
- fonctions JavaScript ;
- portée globale et appel de fonctions définies dans d’autres fichiers.

---

## ex05 — `index.html` + assets

**Fichiers :** `day_1/ex05/index.html`, `style.css`, `normalize.css`, `audio_chain.js`, dossiers `audio/`, `fonts/`, `image/`

### Ce qui a été fait

Page « Art Gallery Blog » réparée pour être valide HTML5 :

- structure sémantique (`header`, `nav`, `main`, `article`, `footer`, `figure`) ;
- feuille de style `style.css` + `normalize.css` ;
- polices et médias locaux ;
- scripts audio (`audio_chain.js`) ;
- validation W3C : **0 erreur, 0 warning** au validateur HTML.

### Comment l’utiliser

Ouvrir `day_1/ex05/index.html` dans le navigateur.  
Pour vérifier la validation, passer le HTML dans le validateur W3C ou utiliser l’outil de validation choisi pendant l’exercice.

### Notions

- structure HTML5 complète et sémantique ;
- inclusion de CSS, polices, images et audio ;
- importance de la validité HTML (balises fermées, attributs corrects, imbrication) ;
- `normalize.css`.

---

## Récapitulatif des commandes

```sh
# ex00
cd day_1/ex00
./myawesomescript.sh bit.ly/1O72s3U

# ex01 à ex05 : ouvrir dans le navigateur
cd day_1
python3 -m http.server 8000
# puis http://localhost:8000/ex01/cv.html, etc.
```

## Notions clés à réviser

- HTML5 sémantique : `header`, `nav`, `main`, `article`, `section`, `footer`, tableaux, listes, formulaires ;
- CSS : sélecteurs, bordures, `border-collapse`, styles internes/externes/inline ;
- JavaScript : événements, `onclick`, `alert`, ordre des scripts, fonctions ;
- shell : arguments, pipes, `curl`, `grep`, `cut` ;
- validation W3C.
