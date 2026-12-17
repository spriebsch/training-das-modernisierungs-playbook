<?php

declare(strict_types=1);

require __DIR__ . '/src/Registration.php';

$registration = new Registration();

echo $registration->participant('{"name":"Ada"}'), PHP_EOL;
echo $registration->courseDate('2026-10-15'), PHP_EOL;
echo $registration->waitingListIndex('Ada', ['Ada', 'Linus']) + 1, PHP_EOL;
echo $registration->statusLabel(Status::Confirmed), PHP_EOL;
