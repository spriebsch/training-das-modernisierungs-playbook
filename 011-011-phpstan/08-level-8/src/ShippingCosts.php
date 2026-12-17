<?php

declare(strict_types=1);

final class ShippingCosts
{
    public function calculate(int $subtotal): int
    {
        if ($subtotal === 0) {
            return 490;
        }

        $fee = 490;

        if ($subtotal >= 5000) {
            $fee = 0;
        } elseif ($subtotal > 0) {
            $fee = 490;
        }

        return $fee;
    }

    public function expressSurcharge(): int
    {
        return $this->fromEuros(2.50);
    }

    private function fromEuros(float $amount): int
    {
        return (int) round($amount * 100);
    }
}
