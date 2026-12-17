<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

function same(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(sprintf('Erwartet: %s; erhalten: %s', var_export($expected, true), var_export($actual, true)));
    }
}

/** @param Closure(): mixed $operation */
function rejects(Closure $operation): void
{
    try {
        $operation();
    } catch (InvalidArgumentException) {
        return;
    }

    throw new RuntimeException('Ungültige Eingabe wurde nicht zurückgewiesen.');
}

$checkout = new Checkout();
$customer = new Customer('Ada');
same('Ada: 1290 Cent (Versand: 490 Cent) Bitte klingeln', $checkout->summary(1000, false, 'SAVE', $customer, ' Bitte klingeln '));
same('Ada: 4800 Cent (Versand: 0 Cent) Hinweis', $checkout->summary(5000, false, 'SAVE', $customer, 'Hinweis'));
same('Ada: 290 Cent (Versand: 490 Cent) Hinweis', $checkout->summary(0, false, 'SAVE', $customer, 'Hinweis'));
same('Ada', (new OrderInput())->customerName('{"customer":"Ada"}'));
same(1000, (new OrderInput())->subtotal('{"subtotal":1000}'));
same(0, (new OrderInput())->subtotal('{"subtotal":0}'));
same(false, (new OrderInput())->express('{"express":false}'));
same(true, (new OrderInput())->express('{"express":true}'));

same('Ada: 1540 Cent (Versand: 740 Cent) Hinweis', $checkout->summary(1000, true, 'SAVE', $customer, 'Hinweis'));

same('Ada: 1490 Cent (Versand: 490 Cent) Hinweis', $checkout->summary(1000, false, '', $customer, 'Hinweis'));

same('Gast: 1490 Cent (Versand: 490 Cent) Hinweis', $checkout->summary(1000, false, '', null, 'Hinweis'));

rejects(static fn (): string => $checkout->summary(1000, false, '', $customer, 42));
rejects(static fn (): string => $checkout->summary(1000, false, '', $customer, null));
rejects(static fn (): string => $checkout->summary(1000, false, '', $customer, []));
rejects(static fn (): string => (new OrderInput())->customerName('42'));
rejects(static fn (): string => (new OrderInput())->customerName('[]'));

rejects(static fn (): string => (new OrderInput())->customerName('{}'));
rejects(static fn (): string => (new OrderInput())->customerName('{"customer":null}'));
rejects(static fn (): string => (new OrderInput())->customerName('{"customer":42}'));
rejects(static fn (): string => (new OrderInput())->customerName('{"customer":[]}'));

rejects(static fn (): int => (new OrderInput())->subtotal('{}'));
rejects(static fn (): int => (new OrderInput())->subtotal('{"subtotal":null}'));
rejects(static fn (): int => (new OrderInput())->subtotal('{"subtotal":"1000"}'));
rejects(static fn (): int => (new OrderInput())->subtotal('{"subtotal":1.5}'));

rejects(static fn (): bool => (new OrderInput())->express('{}'));
rejects(static fn (): bool => (new OrderInput())->express('{"express":null}'));
rejects(static fn (): bool => (new OrderInput())->express('{"express":0}'));
rejects(static fn (): bool => (new OrderInput())->express('{"express":"false"}'));

try {
    (new OrderInput())->customerName('{');
    throw new RuntimeException('Ungültiges JSON wurde nicht zurückgewiesen.');
} catch (JsonException) {
    // Der JSON-Parser weist ungültige Syntax zurück.
}

echo "Alle Tests erfolgreich.\n";
