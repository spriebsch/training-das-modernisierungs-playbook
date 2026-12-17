<?php

declare(strict_types=1);

final class Checkout
{
    public function summary(int $subtotal, bool $express, string $coupon, ?Customer $customer, mixed $note): string
    {
        $shipping = new ShippingCosts();
        $fee = $shipping->calculate($subtotal);

        if ($express) {
            $fee += $shipping->expressSurcharge();
        }

        $discount = $this->discount($coupon);
        if ($discount === false) {
            $discount = 0;
        }

        $total = $this->subtractDiscount($subtotal + $fee, $discount);

        return sprintf(
            '%s: %d Cent (Versand: %d Cent) %s',
            $customer?->name() ?? 'Gast',
            $total,
            $fee,
            $this->note($note),
        );
    }

    private function discount(string $coupon): int|false
    {
        if ($coupon === 'SAVE') {
            return 200;
        }

        return false;
    }

    private function subtractDiscount(int $amount, int $discount): int
    {
        return $amount - $discount;
    }

    private function note(mixed $note): string
    {
        if (!is_string($note)) {
            throw new InvalidArgumentException('Der Hinweis muss eine Zeichenkette sein.');
        }

        return trim($note);
    }
}
