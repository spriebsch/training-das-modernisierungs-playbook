<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ShippingCostsTest extends TestCase
{
    public function testShippingCosts490CentsAtZeroSubtotal(): void
    {
        self::assertSame(490, (new ShippingCosts())->calculate(0));
    }

    public function testShippingCosts490CentsJustBelowTheFreeShippingThreshold(): void
    {
        self::assertSame(490, (new ShippingCosts())->calculate(4999));
    }

    public function testShippingIsFreeAt5000Cents(): void
    {
        self::assertSame(0, (new ShippingCosts())->calculate(5000));
    }

    public function testShippingIsFreeAbove5000Cents(): void
    {
        self::assertSame(0, (new ShippingCosts())->calculate(5001));
    }

    public function testExpressSurchargeIs250Cents(): void
    {
        self::assertSame(250, (new ShippingCosts())->expressSurcharge());
    }
}
