<?php

namespace Config;

use CodeIgniter\Database\Connection;

class Database {
    public static function connect() {
        return new Connection();
    }
}
