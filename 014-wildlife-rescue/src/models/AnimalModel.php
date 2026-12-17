<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DomainException;

class AnimalModel extends Model
{
    public const STATES = [10 => 'Aufnahme', 20 => 'Pflege', 30 => 'Freigegeben', 90 => 'Ausgewildert'];

    public function species(): array
    {
        return array_column($this->db->rows('SELECT * FROM species ORDER BY label'), 'label', 'code');
    }

    public function stock(string $art = '', string $term = ''): array
    {
        $sql = "SELECT a.*, s.label, p.title, CAST(julianday(date('now','localtime')) - julianday(arrived) AS INT) days
                FROM animal a JOIN species s ON a.art=s.code JOIN pen p ON p.id=a.box
                WHERE a.state<>90";
        $params = [];
        if ($art !== '') {
            $sql .= ' AND a.art=?';
            $params[] = $art;
        }
        if ($term !== '') {
            $sql .= ' AND (a.name LIKE ? OR a.origin LIKE ?)';
            $params[] = '%' . $term . '%';
            $params[] = '%' . $term . '%';
        }
        return $this->db->rows($sql . ' ORDER BY a.arrived,a.id', $params);
    }

    public function current(int $id): array
    {
        $rows = $this->db->rows('SELECT * FROM animal WHERE id=? AND state<>90', [$id]);
        if (!$rows) {
            throw new DomainException('Dieses Tier ist nicht im Bestand.');
        }
        return $rows[0];
    }

    public function choices(): array
    {
        $list = [];
        foreach ($this->stock() as $row) {
            $list[$row['id']] = sprintf('#%03d · %s (%s) · %s', $row['id'], $row['name'], $row['label'], $row['title']);
        }
        return $list;
    }

    public function register(array $fields): void
    {
        $name = $this->required($fields, 'name', 'Rufname');
        $origin = $this->required($fields, 'place', 'Fundort');
        $reason = $this->required($fields, 'reason', 'Aufnahmegrund');
        $art = $fields['species'] ?? '';
        if (!isset($this->species()[$art])) {
            throw new DomainException('Bitte eine bekannte Tierart wählen.');
        }
        $box = (int) ($fields['pen'] ?? 0);
        (new PenModel($this->db))->check($box, $art);
        $this->db->prepare('INSERT INTO animal(name,art,origin,reason,box) VALUES(?,?,?,?,?)')
            ->execute([$name, $art, $origin, $reason, $box]);
        $this->log((int) $this->db->lastInsertId(), 'IN', null, $box, $reason);
    }
}
