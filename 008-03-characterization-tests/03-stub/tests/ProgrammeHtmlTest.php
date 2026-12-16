<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

use PHPUnit\Framework\TestCase;

final class ProgrammeHtmlTest extends TestCase
{
    public function testPerformanceListWithoutDatabase(): void
    {
        $rows = json_decode(file_get_contents(__DIR__ . '/rows.json'), true, flags: JSON_THROW_ON_ERROR);
        $performances = $this->createStub(Performances::class);
        $performances->method('load')->willReturn($rows);

        $programme = new Programme($performances);

        self::assertStringEqualsFile(__DIR__ . '/expected.html', $programme->html());
    }
}
