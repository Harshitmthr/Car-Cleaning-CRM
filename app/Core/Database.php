<?php

namespace app\Core;

use PDO;
use PDOException;

class Database
{
    public PDO $pdo;

    public function __construct($host, $db, $user, $pass, $charset = 'utf8mb4')
    {
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // Do not expose DB errors to UI
            error_log($e->getMessage());
            die("Database Connection Error");
        }
    }

    public function prepare($sql)
    {
        return $this->pdo->prepare($sql);
    }
}
