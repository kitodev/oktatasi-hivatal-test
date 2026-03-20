<?php

declare(strict_types=1);

namespace App\Application\Admission;

use App\Domain\Admission\AdmissionScore;
use App\Domain\Admission\CalculationNotPossibleException;
use App\Domain\Admission\ProgramRequirementsProviderInterface;

final readonly class AdmissionPointCalculator
{
    /**
     * @var list<string>
     */
    private const MANDATORY_SUBJECTS = ['magyar nyelv es irodalom', 'tortenelem', 'matematika'];

    public function __construct(
        private ProgramRequirementsProviderInterface $requirementsProvider,
        private BonusPointCalculatorInterface $bonusPointCalculator
    ) {
    }

    /**
     * @param array{
     *     valasztott-szak: array<string, mixed>,
     *     erettsegi-eredmenyek: list<array{nev: string, tipus: string, eredmeny: string}>,
     *     tobbletpontok?: list<array{kategoria: string, tipus: string, nyelv: string}>
     * } $applicationData
     */
    public function calculate(array $applicationData): AdmissionScore
    {
        $examResults = $applicationData['erettsegi-eredmenyek'] ?? [];
        $extraPoints = $applicationData['tobbletpontok'] ?? [];
        $selectedProgram = $applicationData['valasztott-szak'] ?? [];

        $this->assertNoFailingExamResult($examResults);
        $this->assertMandatorySubjectsPresent($examResults);

        $requirements = $this->requirementsProvider->getFor($selectedProgram);
        $basePoints = $this->calculateBasePoints(
            $examResults,
            $requirements->requiredSubject(),
            $requirements->optionalSubjects(),
            $requirements->requiredLevel()
        );
        $bonusPoints = $this->bonusPointCalculator->calculate($examResults, $extraPoints);

        return new AdmissionScore($basePoints, $bonusPoints);
    }

    /**
     * @param list<array{nev: string, tipus: string, eredmeny: string}> $examResults
     */
    private function assertNoFailingExamResult(array $examResults): void
    {
        foreach ($examResults as $examResult) {
            if (self::parsePercent($examResult['eredmeny']) < 20) {
                throw new CalculationNotPossibleException(
                    sprintf(
                        'A pontszámítás nem lehetséges a %s tárgyból elért 20%% alatti eredmény miatt.',
                        $examResult['nev']
                    )
                );
            }
        }
    }

    /**
     * @param list<array{nev: string, tipus: string, eredmeny: string}> $examResults
     */
    private function assertMandatorySubjectsPresent(array $examResults): void
    {
        $subjects = [];
        foreach ($examResults as $examResult) {
            $subjects[] = self::normalize($examResult['nev']);
        }

        foreach (self::MANDATORY_SUBJECTS as $subject) {
            if (!in_array($subject, $subjects, true)) {
                throw new CalculationNotPossibleException(
                    'A pontszámítás nem lehetséges a kötelező érettségi tárgyak hiánya miatt.'
                );
            }
        }
    }

    /**
     * @param list<array{nev: string, tipus: string, eredmeny: string}> $examResults
     * @param list<string> $optionalSubjects
     */
    private function calculateBasePoints(
        array $examResults,
        string $requiredSubject,
        array $optionalSubjects,
        ?string $requiredLevel
    ): int {
        $requiredScore = null;
        $bestOptionalScore = null;

        foreach ($examResults as $examResult) {
            $subject = self::normalize($examResult['nev']);
            $level = self::normalize($examResult['tipus']);
            $score = self::parsePercent($examResult['eredmeny']);

            if ($subject === self::normalize($requiredSubject)) {
                if ($requiredLevel !== null && $level !== self::normalize($requiredLevel)) {
                    throw new CalculationNotPossibleException(
                        sprintf('A pontszámítás nem lehetséges, mert a %s tárgyat emelt szinten kell teljesíteni.', $requiredSubject)
                    );
                }
                $requiredScore = $score;
            }

            foreach ($optionalSubjects as $optionalSubject) {
                if ($subject === self::normalize($optionalSubject)) {
                    $bestOptionalScore = max($bestOptionalScore ?? 0, $score);
                }
            }
        }

        if ($requiredScore === null || $bestOptionalScore === null) {
            throw new CalculationNotPossibleException(
                'A pontszámítás nem lehetséges, mert hiányzik a kötelező vagy kötelezően választható tárgy.'
            );
        }

        return ($requiredScore + $bestOptionalScore) * 2;
    }

    private static function parsePercent(string $value): int
    {
        return (int) rtrim(trim($value), '%');
    }

    private static function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = str_replace(['ő', 'ű', 'ö', 'ü', 'ó', 'ú', 'é', 'á', 'í'], ['o', 'u', 'o', 'u', 'o', 'u', 'e', 'a', 'i'], $value);
        $value = str_replace(['–', '-', '_'], ' ', $value);
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;

        return $value;
    }
}
