<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

require __DIR__ . '/vendor/autoload.php';

echo json_encode((new SqlitePerformances)->load(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
