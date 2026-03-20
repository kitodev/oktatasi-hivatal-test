<?php

declare(strict_types=1);

namespace App\Infrastructure\Admission;

use App\Domain\Admission\CalculationNotPossibleException;
use App\Domain\Admission\ProgramRequirements;
use App\Domain\Admission\ProgramRequirementsProviderInterface;

final class InMemoryProgramRequirementsProvider implements ProgramRequirementsProviderInterface
{
    public function getFor(array $selectedProgram): ProgramRequirements
    {
        $university = self::normalize((string) ($selectedProgram['egyetem'] ?? ''));
        $faculty = self::normalize((string) ($selectedProgram['kar'] ?? ''));
        $program = self::normalize((string) ($selectedProgram['szak'] ?? ''));

        if ($university === 'elte' && $faculty === 'ik' && $program === 'programtervezo informatikus') {
            return new ProgramRequirements(
                requiredSubject: 'matematika',
                optionalSubjects: ['biologia', 'fizika', 'informatika', 'kemia']
            );
        }

        if ($university === 'ppke' && $faculty === 'btk' && $program === 'anglisztika') {
            return new ProgramRequirements(
                requiredSubject: 'angol',
                optionalSubjects: ['francia', 'nemet', 'olasz', 'orosz', 'spanyol', 'tortenelem'],
                requiredLevel: 'emelt'
            );
        }

        throw new CalculationNotPossibleException('A választott szakhoz nem található követelményrendszer.');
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
