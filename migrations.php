<?php

require __DIR__."/vendor/autoload.php";

use Database\Migrations\App;
use Database\Migrations\Cards;
use RotyPHP\Database;

$database = Database::setConnector(__DIR__."/database.db");

foreach ([
    new App(), new Cards()
    ] as $migration) {
    $migration->columns();

    $query = $migration->build();

    $pdo = new PDO("sqlite:database.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec($query);

    echo " SQL -> {$query}";
    echo "\n";
}
