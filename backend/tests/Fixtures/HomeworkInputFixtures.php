<?php

declare(strict_types=1);

namespace Tests\Fixtures;

final class HomeworkInputFixtures
{
    /**
     * @return array<string, mixed>
     */
    public static function successfulCase470(): array
    {
        return [
            'valasztott-szak' => [
                'egyetem' => 'ELTE',
                'kar' => 'IK',
                'szak' => 'Programtervező informatikus',
            ],
            'erettsegi-eredmenyek' => [
                ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '70%'],
                ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
            ],
            'tobbletpontok' => [
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function successfulCase476(): array
    {
        $data = self::successfulCase470();
        $data['erettsegi-eredmenyek'][] = [
            'nev' => 'fizika',
            'tipus' => 'közép',
            'eredmeny' => '98%',
        ];

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public static function missingMandatorySubjectsCase(): array
    {
        return [
            'valasztott-szak' => [
                'egyetem' => 'ELTE',
                'kar' => 'IK',
                'szak' => 'Programtervező informatikus',
            ],
            'erettsegi-eredmenyek' => [
                ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
            ],
            'tobbletpontok' => [
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function belowMinimumHungarianCase(): array
    {
        return [
            'valasztott-szak' => [
                'egyetem' => 'ELTE',
                'kar' => 'IK',
                'szak' => 'Programtervező informatikus',
            ],
            'erettsegi-eredmenyek' => [
                ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '15%'],
                ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
            ],
            'tobbletpontok' => [
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function sameLanguageB2AndC1Case(): array
    {
        $data = self::successfulCase470();
        $data['tobbletpontok'] = [
            ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
            ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'angol'],
        ];

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public static function ppkeAnglisztikaSuccessfulCase(): array
    {
        return [
            'valasztott-szak' => [
                'egyetem' => 'PPKE',
                'kar' => 'BTK',
                'szak' => 'Anglisztika',
            ],
            'erettsegi-eredmenyek' => [
                ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '65%'],
                ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '72%'],
                ['nev' => 'matematika', 'tipus' => 'közép', 'eredmeny' => '70%'],
                ['nev' => 'angol', 'tipus' => 'emelt', 'eredmeny' => '88%'],
                ['nev' => 'német', 'tipus' => 'közép', 'eredmeny' => '91%'],
            ],
            'tobbletpontok' => [
                ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'angol'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function ppkeAnglisztikaWithoutEmeltEnglishCase(): array
    {
        $data = self::ppkeAnglisztikaSuccessfulCase();
        $data['erettsegi-eredmenyek'][3] = ['nev' => 'angol', 'tipus' => 'közép', 'eredmeny' => '88%'];

        return $data;
    }
}
