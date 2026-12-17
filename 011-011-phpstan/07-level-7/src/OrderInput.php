<?php

declare(strict_types=1);

final class OrderInput
{
    public function customerName(string $json): string
    {
        return $this->decode($json)->customer;
    }

    public function subtotal(string $json): int
    {
        return $this->decode($json)->subtotal;
    }

    public function express(string $json): bool
    {
        return $this->decode($json)->express;
    }

    private function decode(string $json): mixed
    {
        return json_decode($json, false, 512, JSON_THROW_ON_ERROR);
    }
}
