<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use PDO;
use Throwable;

final class Database extends PDO
{
    public function __construct(string $file = __DIR__ . '/../../data/station.sqlite')
    {
        putenv('TZ=Europe/Berlin');
        parent::__construct('sqlite:' . $file);
        $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->exec('PRAGMA foreign_keys=ON');
        $this->exec('PRAGMA busy_timeout=3000');
    }

    public function reset(): void
    {
        $this->write(function () {
            $this->exec(file_get_contents(__DIR__ . '/../../data/station.sql'));
        });
    }

    public function rows(string $sql, array $parameters = []): array
    {
        $statement = $this->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }

    public function write(callable $operation): void
    {
        $this->exec('BEGIN IMMEDIATE');
        try {
            $operation();
            $this->exec('COMMIT');
        } catch (Throwable $error) {
            $this->exec('ROLLBACK');
            throw $error;
        }
    }
}
