<?php

/**
 * Outils de manipulation de dates (TD 05).
 *
 * PHP version 8
 *
 * @category Dates
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */

namespace UPJV;

use DateTimeImmutable;

/**
 * Fournit des dates calculées au format JSON.
 *
 * @category Dates
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */
class MesDates
{
    /**
     * Renvoie la date de demain, par exemple {"demain":"29-03-2024"}.
     *
     * @return string Objet JSON contenant la date de demain (JJ-MM-AAAA).
     */
    public function demain(): string
    {
        $demain = (new DateTimeImmutable('tomorrow'))->format('d-m-Y');

        return json_encode(['demain' => $demain], JSON_THROW_ON_ERROR);
    }
}
