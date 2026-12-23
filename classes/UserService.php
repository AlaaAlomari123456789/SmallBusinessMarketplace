
<?php

require_once __DIR__ . "/Database.php";

class UserService {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Register a new user
    public function register($fullName, $email, $password, $phone, $role) {

        if (!in_array($role, ['customer', 'business_owner'])) {
            return false;
        }

        if ($this->findByEmail($email)) {
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (full_name, email, password, phone, role)
                VALUES
                (:full_name, :email, :password, :phone, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':phone' => $phone,
            ':role' => $role
        ]);
    }

    // Find user by email
    public function findByEmail($email) {

        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    // Login
    public function login($email, $password) {

        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}

?>
