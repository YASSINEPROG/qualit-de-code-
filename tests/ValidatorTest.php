<?php

namespace UPJV\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use UPJV\Validator;

#[CoversClass(Validator::class)]
class ValidatorTest extends TestCase
{
    #[DataProvider('datesAcceptees')]
    public function testUneDateApresLaLimiteEstAcceptee(string $valeur, string $limite): void
    {
        $this->assertTrue(Validator::apres($valeur, $limite));
    }

    #[DataProvider('datesRefusees')]
    public function testUneDateNonPosterieureOuInvalideEstRefusee(string $valeur, string $limite): void
    {
        $this->assertFalse(Validator::apres($valeur, $limite));
    }

    public static function datesAcceptees(): array
    {
        return [
            'le lendemain'    => ['2026-12-09', '2026-12-08'],
            'annee suivante'  => ['2027-01-01', '2026-12-31'],
            'jour bissextile' => ['2028-02-29', '2028-02-28'],
            'espaces autour'  => [' 2026-12-09 ', '2026-12-08'],
        ];
    }

    public static function datesRefusees(): array
    {
        return [
            'meme jour'        => ['2026-12-08', '2026-12-08'],
            'jour d\'avant'    => ['2026-12-07', '2026-12-08'],
            'texte vide'       => ['', '2026-12-08'],
            'pas une date'     => ['bonjour', '2026-12-08'],
            'date inexistante' => ['2026-02-30', '2026-01-01'],
            'format francais'  => ['09/12/2026', '2026-12-08'],
            'limite invalide'  => ['2026-12-09', 'demain'],
        ];
    }
}
