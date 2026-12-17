<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ShippingCostsTest extends TestCase
{
    private ShippingCosts $shippingCosts;

    protected function setUp(): void
    {
        $this->shippingCosts = new ShippingCosts();
    }

    public function testShippingIsFreeAboveThreshold(): void
    {
        $this->assertSame(0, $this->shippingCosts->calculate(6000));
    }

    public function testShippingCostsApplyBelowThreshold(): void
    {
        $this->assertSame(490, $this->shippingCosts->calculate(4000));
    }

    public function testShippingIsFreeAtThreshold(): void
    {
        $this->assertSame(0, $this->shippingCosts->calculate(5000));
    }
}
