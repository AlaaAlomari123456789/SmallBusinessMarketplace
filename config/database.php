<?php

class Database {

    private $host = "localhost";
    private $dbname = "small_business_marketplace";
    private $username = "root";
    private $password = "";

    private $connection;

    public function __construct() {

        require_once __DIR__ . "/../config/local.php";

        try {

            $this->connection = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
                $username,
                $password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {

            die("Database connection failed.");

        }
    }

    public function getConnection() {
        return $this->connection;
    }
}

?>