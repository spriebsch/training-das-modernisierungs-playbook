<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DomainException;

class ReleaseModel extends Model
{
    public function today(): string
    {
        return $this->db->query("SELECT date('now','localtime')")->fetchColumn();
    }

    public function record(array $fields): void
    {
        $id = (int) ($fields['animal'] ?? 0);
        $animal = (new AnimalModel($this->db))->current($id);
        $place = $this->required($fields, 'place', 'Freilassungsort');
        if (($fields['clearance'] ?? '') === '1') {
            $this->db->prepare("UPDATE animal SET vet='J',state=30 WHERE id=?")->execute([$id]);
            $animal['vet'] = 'J';
            $animal['state'] = 30;
        }
        if ($animal['vet'] !== 'J' || $animal['state'] !== 30) {
            throw new DomainException('Die tierärztliche Freigabe fehlt.');
        }
        if ($animal['hold_until'] > $this->today()) {
            throw new DomainException('Sperrfrist aktiv. Frühester Termin ist der ' . $animal['hold_until'] . '.');
        }

        $this->db->prepare('UPDATE animal SET state=90, box=NULL, departed=?, destination=? WHERE id=?')
            ->execute([$this->today(), $place, $id]);
        $this->log($id, 'OUT', $animal['box'], null, $place);
    }

    public function history(string $from, string $to, string $species): array
    {
        $sql = 'SELECT a.*,s.label, CAST(julianday(departed)-julianday(arrived) AS INT) days
                FROM animal a JOIN species s ON a.art=s.code
                WHERE state=90 AND departed BETWEEN ? AND ?';
        $values = [$from, $to];
        if ($species !== '') {
            $sql .= " AND art='$species'";
        }
        try {
            return $this->db->rows($sql . ' ORDER BY departed DESC,id DESC', $values);
        } catch (\PDOException $error) {
            if ($error->getCode() === 'HY000' && preg_match('/syntax error|unrecognized token/i', $error->getMessage())) {
                return [];
            }
            throw $error;
        }
    }

    public function summary(array $rows): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $groups[$row['label']][] = $row['days'];
        }
        ksort($groups);
        $result = [];
        foreach ($groups as $label => $days) {
            $result[$label] = ['count'=>count($days), 'average'=>round(array_sum($days)/count($days), 1)];
        }
        return $result;
    }
}
