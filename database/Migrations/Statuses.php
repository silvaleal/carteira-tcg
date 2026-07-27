<?php

namespace Database\Migrations;

use RotyPHP\SQLite3\SQLiteMigration;

class Statuses extends SQLiteMigration {
    public string $table = "statuses";

    public function columns() {
        $this->int('id')->primKey()->autoinc();
        $this->varchar('slug', 32)->unique();
        $this->varchar('label', 64);
        $this->varchar('color', 16);
    }
}
