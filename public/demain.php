<?php

/**
 * Exemple d'utilisation de MesDates : affiche la date de demain en JSON.
 *
 * Usage : cd public && php demain.php
 *
 * PHP version 8
 *
 * @category Dates
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */

require_once __DIR__ . "/../src/MesDates.php";

$objDate = new \UPJV\MesDates();
echo $objDate->demain();
