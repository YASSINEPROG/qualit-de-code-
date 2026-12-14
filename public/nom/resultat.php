<?php

/**
 * Page résultat : affiche en MAJUSCULES le nom saisi dans index.html.
 *
 * PHP version 8
 *
 * @category E2E
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */

$nom = mb_strtoupper(trim($_POST['nom'] ?? ''), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <h1>Nom enregistré</h1>
    <p id="resultat"><?php echo htmlspecialchars($nom); ?></p>
    <a href="index.html">Retour</a>
</body>
</html>
