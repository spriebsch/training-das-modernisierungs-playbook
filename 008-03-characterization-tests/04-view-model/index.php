<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

require_once __DIR__ . '/vendor/autoload.php';

echo (new Programme(new SqlitePerformances))->html();
