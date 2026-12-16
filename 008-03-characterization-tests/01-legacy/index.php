<?php

$db = new PDO('sqlite::memory:');
$db->exec(file_get_contents(__DIR__ . '/performances.sql'));
$rows = $db->query('SELECT title, capacity, sold FROM performances ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);

echo "<ul>\n";

foreach ($rows as $row) {
    $free = $row['capacity'] - $row['sold'];
    $availability = match ($free) {
        0 => 'ausverkauft',
        1 => '1 Platz frei',
        default => "$free Plätze frei",
    };

    echo '<li>' . htmlspecialchars($row['title']) . " – $availability</li>\n";
}

echo "</ul>\n";
