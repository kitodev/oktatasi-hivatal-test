<?php

declare(strict_types=1);

namespace App\Domain\Admission;

interface ProgramRequirementsProviderInterface
{
    /**
     * @param array<string, mixed> $selectedProgram
     */
    public function getFor(array $selectedProgram): ProgramRequirements;
}
