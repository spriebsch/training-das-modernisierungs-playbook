<?php

final class Checkout
{
    public function summary($subtotal, $express, $coupon, $customer, $note)
    {
        $shipping = new ShippingCosts();
        $fee = $shipping->calculate($subtotal);

        if ($express) {
            $fee += $shipping->expressSurcharge();
        }

        $discount = $this->discount($coupon);
        $total = $this->subtractDiscount($subtotal + $fee, $discount);

        return sprintf(
            '%s: %d Cent (Versand: %d Cent) %s',
            $customer->name(),
            $total,
            $fee,
            $this->note($note),
        );
    }

    private function discount($coupon): int
    {
        if ($coupon === 'SAVE') {
            return 200;
        }

        return 0;
    }

    private function subtractDiscount($amount, $discount)
    {
        return $amount - $discount;
    }

    private function note($note)
    {
        return trim($note);
    }
}
