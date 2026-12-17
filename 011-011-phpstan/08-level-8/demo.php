<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$json = '{"customer":"Ada","subtotal":1000,"express":false}';
$input = new OrderInput();
echo (new Checkout())->summary(
    $input->subtotal($json),
    $input->express($json),
    'SAVE',
    new Customer($input->customerName($json)),
    ' Bitte klingeln ',
) . PHP_EOL;
