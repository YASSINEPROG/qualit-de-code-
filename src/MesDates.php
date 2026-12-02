<?php

namespace UPJV;

use DateTimeImmutable;

class MesDates
{
    public function demain(): string
    {
        $demain = (new DateTimeImmutable('tomorrow'))->format('d-m-Y');

        return json_encode(['demain' => $demain], JSON_THROW_ON_ERROR);
    }
}