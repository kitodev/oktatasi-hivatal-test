<?php

declare(strict_types=1);

namespace Tests\Unit\Application;

use App\Application\Clock\ClockInterface;
use App\Application\HealthService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class HealthServiceTest extends TestCase
{
    public function testCheckReturnsExpectedPayload(): void
    {
        $fixedNow = new DateTimeImmutable('2026-03-19T18:30:00+00:00');
        $service = new HealthService(new FixedClock($fixedNow));

        $result = $service->check()->toArray();

        self::assertSame('ok', $result['status']);
        self::assertSame('PHP backend is running', $result['message']);
        self::assertSame('2026-03-19T18:30:00+00:00', $result['time']);
    }
}

final readonly class FixedClock implements ClockInterface
{
    public function __construct(private DateTimeImmutable $fixedNow)
    {
    }

    public function now(): DateTimeImmutable
    {
        return $this->fixedNow;
    }
}
