<?php

declare(strict_types=1);

namespace App\Application\Admission;

interface BonusPointCalculatorInterface
{
    /**
     * @param list<array{nev: string, tipus: string, eredmeny: string}> $examResults
     * @param list<array{kategoria: string, tipus: string, nyelv: string}> $extraPoints
     */
    public function calculate(array $examResults, array $extraPoints): int;
}
