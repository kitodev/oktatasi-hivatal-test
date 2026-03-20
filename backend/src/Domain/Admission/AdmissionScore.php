<?php

declare(strict_types=1);

namespace App\Domain\Admission;

final readonly class AdmissionScore
{
    public function __construct(
        private int $basePoints,
        private int $bonusPoints
    ) {
    }

    public function basePoints(): int
    {
        return $this->basePoints;
    }

    public function bonusPoints(): int
    {
        return $this->bonusPoints;
    }

    public function totalPoints(): int
    {
        return $this->basePoints + $this->bonusPoints;
    }

    /**
     * @return array{alappont: int, tobbletpont: int, osszpont: int}
     */
    public function toArray(): array
    {
        return [
            'alappont' => $this->basePoints,
            'tobbletpont' => $this->bonusPoints,
            'osszpont' => $this->totalPoints(),
        ];
    }
}
