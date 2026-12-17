<?php

final class ShippingCosts
{
    public function calculate($subtotal)
    {
        if ($subtotal >= 5000) {
            $fee = 0;
        } elseif ($subtotal >= 0) {
            $fee = 490;
        }

        return $fee;
    }

    public function expressSurcharge()
    {
        return 250;
    }
}
