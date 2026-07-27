<?php

use App\Controllers\Cards\CardController;
use App\Controllers\HomeController;
use flight\Container;

// $homeController = new HomeController(new CardService(new Card()));

$container = new Container();

Flight::route('GET /', [$container->get(HomeController::class), 'index']);
Flight::route('POST /card/store', [$container->get(CardController::class), 'store']);
Flight::route('GET /card/delete/@id', [$container->get(CardController::class), 'destroy']);
Flight::route('POST /card/status/@id', [$container->get(CardController::class), 'updateStatus']);