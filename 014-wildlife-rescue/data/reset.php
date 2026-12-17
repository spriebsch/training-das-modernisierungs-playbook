<?php declare(strict_types=1);

use spriebsch\wildlife\Database;

require __DIR__ . '/../vendor/autoload.php';

(new Database())->reset();
echo "Stationsdaten wiederhergestellt.\n";
