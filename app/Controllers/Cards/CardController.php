<?php

namespace App\Controllers\Cards;

use App\Services\CardService;
use Flight;
use PureSession\PureSession;

class CardController
{
    public function __construct(
        protected CardService $cardService
    ) {}

    public function store()
    {
        $data = Flight::request()->data->getData();

        try {
            PureSession::set('success', "Nova carta");
            $this->cardService->create($data);
            return Flight::redirect("/");

        } catch (\Throwable $th) {
            PureSession::set('errors', $th->getMessage());
            return Flight::redirect("/");
        }
    }

    public function destroy(int $id)
    {
        try {
            PureSession::set('success', "Carta removida");
            $this->cardService->delete($id);
            return Flight::redirect("/");
        } catch (\Throwable $th) {
            PureSession::set('errors', $th->getMessage());
            return Flight::redirect("/");
        }
    }

    public function updateStatus(int $id)
    {
        $raw = Flight::request()->data->status;
        $statusId = ($raw === '' || $raw === null) ? null : (int) $raw;

        try {
            PureSession::set('success', "Status atualizado");
            $this->cardService->setStatus($id, $statusId);
            return Flight::redirect("/");
        } catch (\Throwable $th) {
            PureSession::set('errors', $th->getMessage());
            return Flight::redirect("/");
        }
    }
}