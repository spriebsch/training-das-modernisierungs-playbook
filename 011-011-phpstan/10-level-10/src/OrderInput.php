<?php

declare(strict_types=1);

final class OrderInput
{
    public function customerName(string $json): string
    {
        $data = $this->decode($json);

        if (!isset($data->customer) || !is_string($data->customer)) {
            throw new InvalidArgumentException('Die Bestellung muss einen Kundennamen als Zeichenkette enthalten.');
        }

        return $data->customer;
    }

    public function subtotal(string $json): int
    {
        return $this->decode($json)->subtotal;
    }

    public function express(string $json): bool
    {
        return $this->decode($json)->express;
    }

    private function decode(string $json): stdClass
    {
        $data = json_decode($json, false, 512, JSON_THROW_ON_ERROR);

        if (!$data instanceof stdClass) {
            throw new InvalidArgumentException('Die Bestellung muss ein JSON-Objekt sein.');
        }

        return $data;
    }
}
