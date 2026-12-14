<?php

/**
 * Contraintes de validation de formulaires (TD 08).
 *
 * PHP version 8
 *
 * @category Validation
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */

namespace UPJV;

use DateTimeImmutable;

/**
 * Validateurs : contrainte « Apres (date) ».
 *
 * @category Validation
 * @package  UPJV
 * @author   Yassine <yassine@example.com>
 * @license  https://opensource.org/licenses/MIT MIT
 * @link     https://github.com/YASSINEPROG/qualit-de-code-
 */
class Validator
{
    public const FORMAT_DATE = 'Y-m-d';

    /**
     * Contrainte « Apres (date) » : la valeur doit être une date valide
     * (AAAA-MM-JJ) strictement postérieure à la date limite.
     *
     * @param string $valeur Date saisie par l'utilisateur.
     * @param string $date   Date limite (AAAA-MM-JJ).
     *
     * @return bool Vrai si la valeur est une date valide après la limite.
     */
    public static function apres(string $valeur, string $date): bool
    {
        $saisie = self::lireDate($valeur);
        $limite = self::lireDate($date);

        if ($saisie === null || $limite === null) {
            return false;
        }

        return $saisie > $limite;
    }

    /**
     * Transforme une chaîne AAAA-MM-JJ en date, ou null si elle est
     * invalide (mauvais format ou date inexistante comme 2026-02-30).
     * Protected et non private : PEAR impose "_" aux méthodes privées,
     * ce que PSR12 interdit.
     *
     * @param string $texte Date à lire.
     *
     * @return DateTimeImmutable|null La date lue, ou null.
     */
    protected static function lireDate(string $texte): ?DateTimeImmutable
    {
        $texte = trim($texte);
        $date = DateTimeImmutable::createFromFormat('!' . self::FORMAT_DATE, $texte);

        if ($date === false || $date->format(self::FORMAT_DATE) !== $texte) {
            return null;
        }

        return $date;
    }
}
