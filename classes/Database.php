
<?php

class Database {

    private $host = "localhost";
    private $dbname = "small_business_marketplace";
    private $username;
    private $password;

    private $connection = null;

    public function __construct() {

        require __DIR__ . "/../config/local.php";

        $this->username = $username;
        $this->password = $password;

        try {

            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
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
