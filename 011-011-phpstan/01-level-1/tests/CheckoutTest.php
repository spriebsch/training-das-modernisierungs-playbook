<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CheckoutTest extends TestCase
{
    public function testSummaryIncludesShippingAndDiscountAndTrimsNote(): void
    {
        $summary = (new Checkout())->summary(1000, false, 'SAVE', new Customer('Ada'), ' Bitte klingeln ');

        self::assertSame('Ada: 1290 Cent (Versand: 490 Cent) Bitte klingeln', $summary);
    }

    public function testShippingIsFreeAt5000CentsBeforeDiscount(): void
    {
        $summary = (new Checkout())->summary(5000, false, 'SAVE', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 4800 Cent (Versand: 0 Cent) Hinweis', $summary);
    }

    public function testShippingAndDiscountApplyToZeroSubtotal(): void
    {
        $summary = (new Checkout())->summary(0, false, 'SAVE', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 290 Cent (Versand: 490 Cent) Hinweis', $summary);
    }

    public function testUnknownCouponGivesNoDiscountJustBelowFreeShippingThreshold(): void
    {
        $summary = (new Checkout())->summary(4999, false, 'UNKNOWN', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 5489 Cent (Versand: 490 Cent) Hinweis', $summary);
    }

    public function testExpressSurchargeIsIncludedInShippingAndTotal(): void
    {
        $summary = (new Checkout())->summary(1000, true, 'SAVE', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 1540 Cent (Versand: 740 Cent) Hinweis', $summary);
    }
}
