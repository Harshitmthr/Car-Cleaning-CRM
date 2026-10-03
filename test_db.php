<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `crm_test_db`");
    $pdo->exec("USE `crm_test_db`");
    $sql = file_get_contents('database.sql');
    $pdo->exec($sql);
    echo "Schema executed successfully on 127.0.0.1.\n";
} catch (Exception $e) {
    echo "Error on 127.0.0.1: " . $e->getMessage() . "\n";
}
