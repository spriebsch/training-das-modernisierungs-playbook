<?php

declare(strict_types=1);

require __DIR__ . '/src/Registration.php';

function expectException(string $expected, Closure $action): void
{
    try {
        $action();
    } catch (Throwable $error) {
        if ($error instanceof $expected) {
            return;
        }

        throw $error;
    }

    throw new RuntimeException("Erwartete Ausnahme $expected blieb aus.");
}

$registration = new Registration();

foreach (['{', 'null', '{}', '{"name":42}'] as $json) {
    expectException(InvalidArgumentException::class, fn() => $registration->participant($json));
}

foreach (['morgen', '2026-02-29', '2026-1-2', "2026-01-02\0"] as $date) {
    expectException(InvalidArgumentException::class, fn() => $registration->courseDate($date));
}

expectException(OutOfBoundsException::class, fn() => $registration->waitingListIndex('Ada', ['Linus']));

if ($registration->waitingListIndex('Ada', ['Ada']) !== 0) {
    throw new RuntimeException('Der erste Eintrag hat den Index 0.');
}

if ($registration->statusLabel(Status::Cancelled) !== 'Storniert') {
    throw new RuntimeException('Eine stornierte Anmeldung muss als storniert erscheinen.');
}

echo "Alle Sonderfälle bestanden.\n";
