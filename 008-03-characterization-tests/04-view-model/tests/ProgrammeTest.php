<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProgrammeTest extends TestCase
{
    #[DataProvider('performances')]
    public function testAvailability(int $sold, string $expected): void
    {
        $performances = $this->createStub(Performances::class);
        $performances->method('load')->willReturn([
            ['title' => 'Romeo & Julia', 'capacity' => 100, 'sold' => $sold],
        ]);

        $models = (new Programme($performances))->viewModels();

        self::assertEquals([new PerformanceViewModel('Romeo & Julia', $expected)], $models);
    }

    public static function performances(): iterable
    {
        yield 'ausverkauft' => [100, 'ausverkauft'];
        yield 'Einzahl'     => [99, '1 Platz frei'];
        yield 'Mehrzahl'    => [98, '2 Plätze frei'];
    }
}
