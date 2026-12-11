# ex03 — `composer install` vs `composer update`

Projet fourni : `openai-php/client`, `symfony/http-client`, `nyholm/psr7`.

## 01 — `composer install`

- Commande : `composer install`
- Source des versions : `composer.lock`
- Le lock n'est pas modifié.
- Versions installées :
  - `nyholm/psr7` 1.8.2
  - `openai-php/client` 0.10.2
  - `symfony/http-client` 7.1.6

## 02 — `composer update`

- Commande : `composer update --no-blocking`
- Source des versions : `composer.json`
- Le lock est réécrit.
- Versions installées :
  - `nyholm/psr7` 1.8.3
  - `openai-php/client` 0.10.3
  - `symfony/http-client` 7.4.26

### Pourquoi `--no-blocking` ?

Composer 2.11 bloque les packages concernés par un avis de sécurité.
L'avis `PKSA-vsw1-c3px-5pp8` touche `openai-php/client` 0.10.2 et 0.10.3.
La contrainte fournie (`^0.10.2`) n'autorise que les 0.10.x, donc aucune version
non vulnérable n'est disponible. `--no-blocking` est utilisé **uniquement pour
cet exercice d'observation**, pas en production.

## Conclusion

- `composer install` installe **exactement** les versions du `composer.lock` :
  installation reproductible.
- `composer update` résout les contraintes de `composer.json` et installe les
  **dernières versions compatibles** : le lock est modifié.

Empreintes des locks :

```
install : 8f24c18bf8c7954ef91c5612b557ea8e
update  : 3db8a99c6fe2171e2fd286b41316b63b
```
