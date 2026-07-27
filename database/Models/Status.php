<?php

namespace Database\Models;

use PDO;
use RotyPHP\SQLite3\SQLiteModel;

class Status extends SQLiteModel
{
    public ?string $table = 'statuses';

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM statuses ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM statuses WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
