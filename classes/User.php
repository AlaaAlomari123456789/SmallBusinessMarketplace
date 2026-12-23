
<?php
require_once __DIR__ . "/Database.php";

abstract class User {
    protected $userId;
    protected $fullName;
    protected $email;
    protected $password;
    protected $phone;
    protected $role;
    protected $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
}
?>
