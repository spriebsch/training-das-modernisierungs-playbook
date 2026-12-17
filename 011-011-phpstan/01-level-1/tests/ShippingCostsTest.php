<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ShippingCostsTest extends TestCase
{
    public function testExpressSurchargeIs250Cents(): void
    {
        self::assertSame(250, (new ShippingCosts())->expressSurcharge());
    }
}
