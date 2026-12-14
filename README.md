# Qualité de code — TD 05 à TD 08

| TD | Contenu | Où |
|---|---|---|
| 05 | `UPJV\MesDates::demain()` renvoie `{"demain":"JJ-MM-AAAA"}`, conforme PSR1/PSR12 et PEAR (norme par défaut de phpcs 3) | `src/MesDates.php`, `public/demain.php` |
| 06 | Action : `ls`, checkout, lint phpcs, déclenchée au push et aux pull requests vers `main` ; action `check_tree` | `.github/workflows/` (branches `mes-dates`, `check_tree`) |
| 07 | Tests PHPUnit de `MesDates`, couverture 100 % de `src/` exigée dans la CI | `tests/MesDatesTest.php`, `phpunit.xml` |
| 08 | Contrainte **Apres (date)** + exemple de formulaire ; test end-to-end TestCafe (nom → MAJUSCULES) | `src/Validator.php`, `public/forms/apres.php`, `public/nom/`, `tests/e2e/` |

## Installation

```bash
composer install
npm ci
```

## Commandes

| Commande | Rôle |
|---|---|
| `cd public && php demain.php` | Affiche la date de demain en JSON |
| `vendor/bin/phpcs --standard=PEAR src public` | Lint, norme de base |
| `vendor/bin/phpcs --standard=PSR1,PSR12 src public` | Lint PSR1 + PSR12 |
| `vendor/bin/phpunit --testdox` | Tests unitaires |
| `composer coverage` | Rapport de couverture HTML dans `coverage/` (nécessite Xdebug ou PCOV) |
| `npx testcafe chrome:headless tests/e2e/ --app "php -S localhost:8000 -t public" --app-init-delay 2000` | Tests end-to-end |

## Contrainte Apres (date)

`Validator::apres(string $valeur, string $date): bool` renvoie `true` si `$valeur` est une date
`AAAA-MM-JJ` valide **strictement postérieure** à `$date`. Les dates inexistantes (`2026-02-30`),
les autres formats et les textes quelconques sont refusés.

Exemple : `php -S localhost:8000 -t public` puis http://localhost:8000/forms/apres.php
