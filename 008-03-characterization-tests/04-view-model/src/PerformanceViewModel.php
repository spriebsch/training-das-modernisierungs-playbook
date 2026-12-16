<?php declare(strict_types=1);

namespace ThePHPcc\Theatre;

final readonly class PerformanceViewModel
{
    public function __construct(public string $title, public string $availability)
    {
    }
}
