<?php

class Model {
    protected $db;

    public function __construct() {
        // Panggil koneksi PDO dari file config
        global $pdo;
        if ($pdo) {
            $this->db = $pdo;
        } else {
            // Jika $pdo tidak terdefinisi, coba include file config
            $configFile = __DIR__ . '/../config/database.php';
            if (file_exists($configFile)) {
                require_once $configFile;
                global $pdo; // Coba lagi ambil $pdo setelah include
                if ($pdo) {
                    $this->db = $pdo;
                } else {
                    die("Error: PDO connection object not found.");
                }
            } else {
                die("Error: Database config file not found.");
            }
        }
    }
}