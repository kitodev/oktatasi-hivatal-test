<?php

declare(strict_types=1);

namespace App\Application;

use App\Application\Clock\ClockInterface;
use App\Domain\HealthStatus;

final readonly class HealthService
{
    public function __construct(private ClockInterface $clock)
    {
    }

    public function check(): HealthStatus
    {
        return new HealthStatus(
            status: 'ok',
            message: 'PHP backend is running',
            timestamp: $this->clock->now()
        );
    }
}
