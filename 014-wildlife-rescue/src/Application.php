<?php declare(strict_types=1);

namespace spriebsch\wildlife;

final class Application extends FrontController
{
    protected function routes(): array
    {
        return [
            '/' => [AnimalController::class, 'index'],
            '/aufnahme' => [AnimalController::class, 'admit', true],
            '/gehege' => [PenController::class, 'overview'],
            '/verlegung' => [PenController::class, 'transfer', true],
            '/statistik' => [ReleaseController::class, 'statistics'],
            '/auswilderung' => [ReleaseController::class, 'release', true],
        ];
    }
}
