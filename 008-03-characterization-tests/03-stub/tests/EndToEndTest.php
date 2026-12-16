<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

use PHPUnit\Framework\TestCase;

final class EndToEndTest extends TestCase
{
    public function testPerformanceList(): void
    {
        ob_start();

        try {
            require __DIR__ . '/../index.php';
            self::assertStringEqualsFile(__DIR__ . '/expected.html', ob_get_contents());
        } finally {
            ob_end_clean();
        }
    }
}
