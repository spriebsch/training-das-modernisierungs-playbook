<?php

declare(strict_types=1);

enum Status
{
    case Confirmed;
    case Waiting;
    case Cancelled;
}

final class Registration
{
    public function participant(string $json): string
    {
        $data = json_decode($json, true);

        return $data['name'];
    }

    public function courseDate(string $date): string
    {
        $day = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $day->format('d.m.Y');
    }

    /** @param list<string> $waitingList */
    public function waitingListIndex(string $name, array $waitingList): int
    {
        return array_search($name, $waitingList, true);
    }

    public function statusLabel(Status $status): string
    {
        return match ($status) {
            Status::Confirmed => 'Angemeldet',
            Status::Waiting => 'Auf der Warteliste',
        };
    }
}
