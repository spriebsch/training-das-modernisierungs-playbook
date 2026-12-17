<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DomainException;

abstract class Model
{
    public function __construct(protected Database $db) {}

    protected function required(array $fields, string $key, string $label): string
    {
        $value = trim($fields[$key] ?? '');
        if ($value === '' || strlen($value) > 250) {
            throw new DomainException('Bitte prüfen Sie das Feld „' . $label . '“.');
        }
        return $value;
    }

    protected function log(int $id, string $action, ?int $from, ?int $to, string $memo): void
    {
        $this->db->prepare('INSERT INTO journal(nr,action,old_box,new_box,memo) VALUES(?,?,?,?,?)')
            ->execute([$id, $action, $from, $to, $memo]);
    }
}
