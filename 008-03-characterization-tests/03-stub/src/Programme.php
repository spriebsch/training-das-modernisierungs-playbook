<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

final readonly class Programme
{
    public function __construct(private Performances $performances)
    {
    }

    public function html(): string
    {
        $html = "<ul>\n";

        foreach ($this->performances->load() as $row) {
            $free = $row['capacity'] - $row['sold'];
            $availability = match ($free) {
                0 => 'ausverkauft',
                1 => '1 Platz frei',
                default => "$free Plätze frei",
            };

            $html .= '<li>' . htmlspecialchars($row['title']) . " – $availability</li>\n";
        }

        return $html . "</ul>\n";
    }
}
