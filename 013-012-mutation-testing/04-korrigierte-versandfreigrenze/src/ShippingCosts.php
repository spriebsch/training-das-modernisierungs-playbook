<?php

declare(strict_types=1);

final class ShippingCosts
{
    public function calculate(int $orderValueInCents): int
    {
        if ($orderValueInCents >= 5000) {
            return 0;
        }

        return 490;
    }
}
