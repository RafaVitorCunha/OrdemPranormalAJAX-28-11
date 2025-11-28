<?php
require_once __DIR__ . "/config.php";

class Connection {
    private static $conn;

    public static function getConn() {
        if (self::$conn === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            try {
                self::$conn = new PDO($dsn, DB_USER, DB_PASSWORD);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                if (defined('AMB_DEV') && AMB_DEV) {
                    throw $e;
                } else {
                    die("Erro ao conectar ao banco de dados.");
                }
            }
        }
        return self::$conn;
    }
}
