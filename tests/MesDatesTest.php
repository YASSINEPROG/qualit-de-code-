<?php

namespace UPJV\Tests;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use UPJV\MesDates;

#[CoversClass(MesDates::class)]
class MesDatesTest extends TestCase
{
    private string $json;

    protected function setUp(): void
    {
        $this->json = (new MesDates())->demain();
    }

    public function testDemainRenvoieDuJson(): void
    {
        $this->assertJson($this->json);
    }

    public function testLeJsonContientUniquementLaCleDemain(): void
    {
        $donnees = json_decode($this->json, true);

        $this->assertIsArray($donnees);
        $this->assertSame(['demain'], array_keys($donnees));
    }

    public function testLaDateEstAuFormatJourMoisAnnee(): void
    {
        $donnees = json_decode($this->json, true);

        $this->assertMatchesRegularExpression('/^\d{2}-\d{2}-\d{4}$/', $donnees['demain']);
    }

    public function testLaDateEstBienCelleDeDemain(): void
    {
        $attendu = (new DateTimeImmutable('tomorrow'))->format('d-m-Y');

        $this->assertJsonStringEqualsJsonString(
            json_encode(['demain' => $attendu]),
            $this->json
        );
    }

    public function testLaDateEstAujourdhuiPlusUnJour(): void
    {
        $donnees = json_decode($this->json, true);
        $demain = DateTimeImmutable::createFromFormat('!d-m-Y', $donnees['demain']);
        $aujourdhui = new DateTimeImmutable('today');

        $this->assertSame(1, $aujourdhui->diff($demain)->days);
        $this->assertGreaterThan($aujourdhui, $demain);
    }
}
