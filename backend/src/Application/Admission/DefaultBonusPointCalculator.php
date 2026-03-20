<?php

declare(strict_types=1);

namespace App\Application\Admission;

final class DefaultBonusPointCalculator implements BonusPointCalculatorInterface
{
    /**
     * @param list<array{nev: string, tipus: string, eredmeny: string}> $examResults
     * @param list<array{kategoria: string, tipus: string, nyelv: string}> $extraPoints
     */
    public function calculate(array $examResults, array $extraPoints): int
    {
        $points = 0;
        $languagePointByLanguage = [];

        foreach ($examResults as $examResult) {
            if (self::normalize($examResult['tipus']) === 'emelt' && self::parsePercent($examResult['eredmeny']) >= 45) {
                $points += 50;
            }
        }

        foreach ($extraPoints as $extraPoint) {
            if (self::normalize($extraPoint['kategoria']) !== 'nyelvvizsga') {
                continue;
            }

            $type = self::normalize($extraPoint['tipus']);
            $language = self::normalize($extraPoint['nyelv'] ?? '');

            $currentPoints = 0;
            if ($type === 'b2') {
                $currentPoints = 28;
            } elseif ($type === 'c1') {
                $currentPoints = 40;
            }

            if ($currentPoints > 0 && $language !== '') {
                $languagePointByLanguage[$language] = max(
                    $languagePointByLanguage[$language] ?? 0,
                    $currentPoints
                );
            }
        }

        $points += array_sum($languagePointByLanguage);

        return min(100, $points);
    }

    private static function parsePercent(string $value): int
    {
        return (int) rtrim(trim($value), '%');
    }

    private static function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = str_replace(['ő', 'ű', 'ö', 'ü', 'ó', 'ú', 'é', 'á', 'í'], ['o', 'u', 'o', 'u', 'o', 'u', 'e', 'a', 'i'], $value);

        return $value;
    }
}
