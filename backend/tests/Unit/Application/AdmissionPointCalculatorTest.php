<?php

declare(strict_types=1);

namespace Tests\Unit\Application;

use App\Application\Admission\AdmissionPointCalculator;
use App\Application\Admission\DefaultBonusPointCalculator;
use App\Domain\Admission\CalculationNotPossibleException;
use App\Infrastructure\Admission\InMemoryProgramRequirementsProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Fixtures\HomeworkInputFixtures;

final class AdmissionPointCalculatorTest extends TestCase
{
    private AdmissionPointCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new AdmissionPointCalculator(
            new InMemoryProgramRequirementsProvider(),
            new DefaultBonusPointCalculator()
        );
    }

    public function testCalculatesExpectedTotalFor470Case(): void
    {
        $result = $this->calculator->calculate(HomeworkInputFixtures::successfulCase470());

        self::assertSame(370, $result->basePoints());
        self::assertSame(100, $result->bonusPoints());
        self::assertSame(470, $result->totalPoints());
    }

    public function testCalculatesExpectedTotalFor476Case(): void
    {
        $result = $this->calculator->calculate(HomeworkInputFixtures::successfulCase476());

        self::assertSame(376, $result->basePoints());
        self::assertSame(100, $result->bonusPoints());
        self::assertSame(476, $result->totalPoints());
    }

    public function testUsesOnlyBestLanguageExamPerLanguageForBonus(): void
    {
        $result = $this->calculator->calculate(HomeworkInputFixtures::sameLanguageB2AndC1Case());

        self::assertSame(370, $result->basePoints());
        self::assertSame(90, $result->bonusPoints());
        self::assertSame(460, $result->totalPoints());
    }

    public function testCalculatesPpkeAnglisztikaWithRequiredEmeltEnglish(): void
    {
        $result = $this->calculator->calculate(HomeworkInputFixtures::ppkeAnglisztikaSuccessfulCase());

        self::assertSame(358, $result->basePoints());
        self::assertSame(90, $result->bonusPoints());
        self::assertSame(448, $result->totalPoints());
    }

    #[DataProvider('invalidDataProvider')]
    public function testThrowsExceptionForInvalidInput(array $data, string $expectedMessage): void
    {
        $this->expectException(CalculationNotPossibleException::class);
        $this->expectExceptionMessage($expectedMessage);

        $this->calculator->calculate($data);
    }

    /**
     * @return iterable<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function invalidDataProvider(): iterable
    {
        yield 'missing mandatory subjects' => [
            HomeworkInputFixtures::missingMandatorySubjectsCase(),
            'A pontszámítás nem lehetséges a kötelező érettségi tárgyak hiánya miatt.',
        ];

        yield 'failing mandatory exam' => [
            HomeworkInputFixtures::belowMinimumHungarianCase(),
            'A pontszámítás nem lehetséges a magyar nyelv és irodalom tárgyból elért 20% alatti eredmény miatt.',
        ];

        yield 'ppke english not emelt' => [
            HomeworkInputFixtures::ppkeAnglisztikaWithoutEmeltEnglishCase(),
            'A pontszámítás nem lehetséges, mert a angol tárgyat emelt szinten kell teljesíteni.',
        ];
    }
}
