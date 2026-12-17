<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OrderInputTest extends TestCase
{
    public function testReadsCustomerNameFromJson(): void
    {
        self::assertSame('Ada', (new OrderInput())->customerName('{"customer":"Ada"}'));
    }

    public function testReadsSubtotalAsInteger(): void
    {
        self::assertSame(1000, (new OrderInput())->subtotal('{"subtotal":1000}'));
    }

    public function testReadsDisabledExpressShippingAsFalse(): void
    {
        self::assertFalse((new OrderInput())->express('{"express":false}'));
    }
}
