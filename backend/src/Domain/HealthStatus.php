<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;

final readonly class HealthStatus
{
    public function __construct(
        private string $status,
        private string $message,
        private DateTimeImmutable $timestamp
    ) {
    }

    /**
     * @return array{status: string, message: string, time: string}
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'message' => $this->message,
            'time' => $this->timestamp->format(DATE_ATOM),
        ];
    }
}
