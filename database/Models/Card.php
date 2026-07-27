<?php

namespace Database\Models;

use PDO;
use RotyPHP\SQLite3\SQLiteModel;

# Criando nosso Model.
class Card extends SQLiteModel
{
    public ?string $table = 'cards';

    public function getFiltered(array $filters = [], ?string $orderBy = null, string $direction = 'ASC')
    {
        $sql = 'SELECT cards.*, statuses.slug AS status_slug, statuses.label AS status_label, statuses.color AS status_color
                FROM cards
                LEFT JOIN statuses ON statuses.id = cards.status_id';
        $bindings = [];
        $conditions = [];

        if (!empty($filters['name'])) {
            $conditions[] = 'cards.name LIKE :name';
            $bindings[':name'] = '%' . $filters['name'] . '%';
        }
        if (isset($filters['price_min']) && $filters['price_min'] !== '') {
            $conditions[] = 'cards.price >= :price_min';
            $bindings[':price_min'] = (float) $filters['price_min'];
        }
        if (isset($filters['price_max']) && $filters['price_max'] !== '') {
            $conditions[] = 'cards.price <= :price_max';
            $bindings[':price_max'] = (float) $filters['price_max'];
        }
        if (isset($filters['status']) && $filters['status'] !== '') {
            if ($filters['status'] === 'none') {
                $conditions[] = 'cards.status_id IS NULL';
            } else {
                $conditions[] = 'statuses.slug = :status';
                $bindings[':status'] = $filters['status'];
            }
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $allowedSorts = ['name', 'price', 'uniqueId'];
        if ($orderBy && in_array($orderBy, $allowedSorts, true)) {
            $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
            $sql .= " ORDER BY cards.{$orderBy} {$direction}";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setStatus(int $cardId, ?int $statusId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE cards SET status_id = :status_id WHERE id = :id');
        return $stmt->execute([
            ':status_id' => $statusId,
            ':id' => $cardId,
        ]);
    }
}