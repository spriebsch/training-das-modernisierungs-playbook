<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DomainException;

class PenModel extends Model
{
    public function occupancy(): array
    {
        return $this->db->rows('SELECT p.*, count(a.id) occupied, p.capacity-count(a.id) free
            FROM pen p LEFT JOIN animal a ON p.id=a.box AND a.state<>90
            GROUP BY p.id ORDER BY p.id');
    }

    public function available(): array
    {
        $list = [];
        foreach ($this->occupancy() as $row) {
            if (!$row['closed'] && $row['free'] > 0) {
                $kind = ['V'=>'Vögel', 'B'=>'Säugetiere', '*'=>'alle Arten'][$row['kind']];
                $list[$row['id']] = $row['title'] . ' · ' . $kind . ' · frei ' . $row['free'];
            }
        }
        return $list;
    }

    public function check(int $id, string $art): void
    {
        if (!isset($this->available()[$id])) {
            throw new DomainException('Das Gehege ist nicht verfügbar.');
        }
        $suitable = $this->db->rows("SELECT p.id FROM pen p JOIN species s ON s.code=?
            WHERE p.id=? AND (p.kind='*' OR p.kind=s.kind)", [$art, $id]);
        if (!$suitable) {
            throw new DomainException('Das Gehege ist für diese Tierart ungeeignet.');
        }
    }

    public function move(array $fields): void
    {
        $animal = (new AnimalModel($this->db))->current((int) ($fields['animal'] ?? 0));
        $target = (int) ($fields['pen'] ?? 0);
        if ($animal['box'] === $target) {
            throw new DomainException('Das Tier ist bereits dort untergebracht.');
        }
        $this->check($target, $animal['art']);
        $note = $this->required($fields, 'note', 'Anlass');
        $this->db->prepare('UPDATE animal SET box=?, state=CASE WHEN state=10 THEN 20 ELSE state END WHERE id=?')
            ->execute([$target, $animal['id']]);
        $this->log($animal['id'], 'MV', $animal['box'], $target, $note);
    }

    public function recentMoves(): array
    {
        return $this->db->rows("SELECT j.stamp,j.memo,a.name,p.title source,q.title target
            FROM journal j JOIN animal a ON a.id=j.nr
            JOIN pen p ON p.id=j.old_box JOIN pen q ON q.id=j.new_box
            WHERE j.action='MV' AND a.state<>90 ORDER BY j.stamp DESC,j.id DESC LIMIT 6");
    }
}
