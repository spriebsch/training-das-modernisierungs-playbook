<?php declare(strict_types=1);

namespace spriebsch\wildlife;

final class View
{
    private array $data = [];

    public function assign(string $name, mixed $value): void
    {
        $this->data[$name] = $value;
    }

    public function render(string $template, string $title): string
    {
        extract($this->data, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/../../views/layout.php';
        return ob_get_clean();
    }

    public function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function options(array $items, mixed $selected): string
    {
        $html = '';
        foreach ($items as $key => $text) {
            $choice = (string) $key === (string) $selected ? ' selected' : '';
            $html .= sprintf('<option value="%s"%s>%s</option>', $this->escape($key), $choice, $this->escape($text));
        }
        return $html;
    }

    public function date(string $iso): string
    {
        return date('d.m.Y', strtotime($iso));
    }
}
