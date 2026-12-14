<?php

/**
 * Exemple d'utilisation de la contrainte « Apres (date) ».
 *
 * Lancer : php -S localhost:8000 -t public
 * puis ouvrir http://localhost:8000/forms/apres.php
 *
 * PHP version 8
 *
 * @category Validation
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */

require_once __DIR__ . '/../../src/Validator.php';

use UPJV\Validator;

$limite = date('Y-m-d');
$date = $_POST['date'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = Validator::apres($date, $limite)
        ? 'Date valide : elle est bien après le ' . $limite . '.'
        : 'Erreur : la date doit être après le ' . $limite . '.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrainte Apres (date)</title>
</head>
<body>
    <h1>Réserver un rendez-vous</h1>
    <form method="post">
        <label for="date">Date du rendez-vous (après aujourd'hui) :</label>
        <input type="date" id="date" name="date"
               value="<?php echo htmlspecialchars($date); ?>">
        <button type="submit" id="valider">Valider</button>
    </form>
<?php if ($message !== '') : ?>
    <p id="message"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>
</body>
</html>
