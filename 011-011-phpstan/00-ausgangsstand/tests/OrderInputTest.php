<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OrderInputTest extends TestCase
{
    public function testReadsCustomerName(): void
    {
        self::assertSame('Ada', (new OrderInput())->customerName('{"customer":"Ada"}'));
    }

    public function testReadsSubtotalInCents(): void
    {
        self::assertSame(1000, (new OrderInput())->subtotal('{"subtotal":1000}'));
    }

    public function testDistinguishesStandardAndExpressShipping(): void
    {
        $input = new OrderInput();

        self::assertFalse($input->express('{"express":false}'));
        self::assertTrue($input->express('{"express":true}'));
    }

    public function testRejectsMalformedJson(): void
    {
        $this->expectException(JsonException::class);

        (new OrderInput())->subtotal('{"subtotal":');
    }
}
