<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

use PDO;

final class SqlitePerformances implements Performances
{
    public function load(): array
    {
        $db = new PDO('sqlite::memory:');
        $db->exec(file_get_contents(__DIR__ . '/../performances.sql'));

        return $db->query('SELECT title, capacity, sold FROM performances ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }
}
