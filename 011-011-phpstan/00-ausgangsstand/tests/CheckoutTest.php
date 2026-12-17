<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CheckoutTest extends TestCase
{
    public function testExpressSurchargeIsAddedToStandardShipping(): void
    {
        $summary = (new Checkout())->summary(1000, true, '', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 1740 Cent (Versand: 740 Cent) Hinweis', $summary);
    }

    public function testExpressSurchargeAppliesEvenWhenStandardShippingIsFree(): void
    {
        $summary = (new Checkout())->summary(5000, true, '', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 5250 Cent (Versand: 250 Cent) Hinweis', $summary);
    }

    public function testSummaryIncludesShippingAndDiscountAndTrimsTheNote(): void
    {
        $summary = (new Checkout())->summary(1000, false, 'SAVE', new Customer('Ada'), ' Bitte klingeln ');

        self::assertSame('Ada: 1290 Cent (Versand: 490 Cent) Bitte klingeln', $summary);
    }

    public function testFreeShippingUsesTheSubtotalBeforeDiscount(): void
    {
        $summary = (new Checkout())->summary(5000, false, 'SAVE', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 4800 Cent (Versand: 0 Cent) Hinweis', $summary);
    }

    public function testDiscountAppliesEvenWhenTheSubtotalIsZero(): void
    {
        $summary = (new Checkout())->summary(0, false, 'SAVE', new Customer('Ada'), 'Hinweis');

        self::assertSame('Ada: 290 Cent (Versand: 490 Cent) Hinweis', $summary);
    }

    public function testUnknownCouponDoesNotReduceTheTotal(): void
    {
        $summary = (new Checkout())->summary(1000, false, 'UNKNOWN', new Customer('Lin'), 'Abstellen');

        self::assertSame('Lin: 1490 Cent (Versand: 490 Cent) Abstellen', $summary);
    }
}
