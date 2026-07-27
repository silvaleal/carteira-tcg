<?php

namespace App\Controllers;

use App\Services\CardService;
use Flight;

class HomeController
{
    public function __construct(
        protected CardService $cardService
    ) {
    }

    public function index()
    {
        $filters = [
            'name' => Flight::request()->query->name ?? '',
            'price_min' => Flight::request()->query->price_min ?? '',
            'price_max' => Flight::request()->query->price_max ?? '',
            'status' => Flight::request()->query->status ?? '',
        ];
        $sort = Flight::request()->query->sort ?? null;
        $dir = Flight::request()->query->dir ?? 'ASC';

        $cards = $this->cardService->getFiltered($filters, $sort, $dir);
        $totals = $this->cardService->getTotals();
        $statuses = $this->cardService->getStatuses();

        return Flight::render("home", [
            'cards' => $cards,
            'totals' => $totals,
            'filters' => $filters,
            'sort' => $sort,
            'dir' => $dir,
            'statuses' => $statuses,
        ]);
    }
}