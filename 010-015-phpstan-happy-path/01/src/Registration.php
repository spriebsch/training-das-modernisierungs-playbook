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

        if (!is_array($data) || !is_string($data['name'] ?? null)) {
            throw new InvalidArgumentException('Die Anmeldung muss einen Namen als Zeichenkette enthalten.');
        }

        return $data['name'];
    }

    public function courseDate(string $date): string
    {
        if (str_contains($date, "\0")) {
            throw new InvalidArgumentException('Das Kursdatum enthält ein Nullbyte.');
        }

        $day = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if ($day === false || $day->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException('Erwartet wird ein gültiges Kursdatum im Format JJJJ-MM-TT.');
        }

        return $day->format('d.m.Y');
    }

    /** @param list<string> $waitingList */
    public function waitingListIndex(string $name, array $waitingList): int
    {
        $index = array_search($name, $waitingList, true);

        if ($index === false) {
            throw new OutOfBoundsException("$name steht nicht auf der Warteliste.");
        }

        return $index;
    }

    public function statusLabel(Status $status): string
    {
        return match ($status) {
            Status::Confirmed => 'Angemeldet',
            Status::Waiting => 'Auf der Warteliste',
            Status::Cancelled => 'Storniert',
        };
    }
}
