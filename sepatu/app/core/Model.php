<?php
require_once __DIR__ . '/../config/Database.php';

class Model extends Database {
    public function __construct() {
        parent::__construct();
    }
}
