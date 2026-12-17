<?php

final class OrderInput
{
    public function customerName($json)
    {
        return $this->decode($json)->customer;
    }

    public function subtotal($json)
    {
        return $this->decode($json)->subtotal;
    }

    public function express($json)
    {
        return $this->decode($json)->express;
    }

    private function decode($json)
    {
        return json_decode($json, false, 512, JSON_THROW_ON_ERROR);
    }
}
