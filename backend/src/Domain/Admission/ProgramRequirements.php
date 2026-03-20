<?php

declare(strict_types=1);

namespace App\Domain\Admission;

final readonly class ProgramRequirements
{
    /**
     * @param list<string> $optionalSubjects
     */
    public function __construct(
        private string $requiredSubject,
        private array $optionalSubjects,
        private ?string $requiredLevel = null
    ) {
    }

    public function requiredSubject(): string
    {
        return $this->requiredSubject;
    }

    /**
     * @return list<string>
     */
    public function optionalSubjects(): array
    {
        return $this->optionalSubjects;
    }

    public function requiredLevel(): ?string
    {
        return $this->requiredLevel;
    }
}
