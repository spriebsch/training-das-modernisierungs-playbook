<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

final readonly class Programme
{
    public function __construct(private Performances $performances)
    {
    }

    /** @return list<PerformanceViewModel> */
    public function viewModels(): array
    {
        $models = [];

        foreach ($this->performances->load() as $row) {
            $free = $row['capacity'] - $row['sold'];
            $availability = match ($free) {
                0 => 'ausverkauft',
                1 => '1 Platz frei',
                default => "$free Plätze frei",
            };

            $models[] = new PerformanceViewModel($row['title'], $availability);
        }

        return $models;
    }

    public function html(): string
    {
        $html = "<ul>\n";

        foreach ($this->viewModels() as $model) {
            $html .= '<li>' . htmlspecialchars($model->title) . " – $model->availability</li>\n";
        }

        return $html . "</ul>\n";
    }
}
