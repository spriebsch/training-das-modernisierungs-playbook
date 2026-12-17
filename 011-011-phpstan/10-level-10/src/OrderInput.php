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
        $data = $this->decode($json);

        if (!isset($data->subtotal) || !is_int($data->subtotal)) {
            throw new InvalidArgumentException('Die Zwischensumme in Cent muss eine ganze Zahl sein.');
        }

        return $data->subtotal;
    }

    public function express(string $json): bool
    {
        $data = $this->decode($json);

        if (!isset($data->express) || !is_bool($data->express)) {
            throw new InvalidArgumentException('Die Angabe zum Expressversand muss ein boolescher Wert sein.');
        }

        return $data->express;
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
