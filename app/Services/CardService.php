<?php

namespace App\Services;

use Database\Models\Card;
use Database\Models\Status;

class CardService
{
    public function __construct(
        protected Card $cardModel,
        protected Status $statusModel
    ) {
    }

    public function getAll()
    {
        return $this->cardModel->getAll();
    }

    public function getFiltered(array $filters = [], ?string $orderBy = null, string $direction = 'ASC')
    {
        return $this->cardModel->getFiltered($filters, $orderBy, $direction);
    }

    public function getTotals()
    {
        $cards = $this->cardModel->getAll();

        return [
            'total_cards' => count($cards),
            'total_price' => array_sum(array_column($cards, 'price')),
        ];
    }

    public function getStatuses(): array
    {
        return $this->statusModel->all();
    }

    public function create(array $data)
    {
        $this->cardModel->create($data);
    }

    public function delete(int $id)
    {
        $this->cardModel->delete(['id' => $id]);
    }

    public function setStatus(int $cardId, ?int $statusId): bool
    {
        if ($statusId !== null) {
            $status = $this->statusModel->find($statusId);
            if (!$status) {
                throw new \InvalidArgumentException("Status inválido");
            }
        }
        return $this->cardModel->setStatus($cardId, $statusId);
    }

}