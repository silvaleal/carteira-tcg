<?php

namespace Database\Migrations;

use RotyPHP\SQLite3\SQLiteMigration;
 
class Cards extends SQLiteMigration {
    public string $table = "cards";
 
    public function columns() {
        $this->int('id')->primKey()->autoinc();
        $this->text('uniqueId');
        $this->text('name');
        $this->float('price');
        $this->int('status_id');
    }
}