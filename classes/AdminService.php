
<?php

require_once __DIR__ . "/Database.php";

class AdminService {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getPendingStores() {
        $sql = "SELECT * FROM stores WHERE status = 'pending'";
        return $this->db->query($sql)->fetchAll();
    }

    public function approveStore($storeId) {
        $sql = "UPDATE stores SET status = 'approved'
                WHERE store_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $storeId]);
    }

    public function rejectStore($storeId) {
        $sql = "UPDATE stores SET status = 'rejected'
                WHERE store_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $storeId]);
    }

    public function getPendingProducts() {
        $sql = "SELECT * FROM products WHERE status = 'pending'";
        return $this->db->query($sql)->fetchAll();
    }

    public function approveProduct($productId) {
        $sql = "UPDATE products SET status = 'approved'
                WHERE product_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $productId]);
    }

    public function rejectProduct($productId) {
        $sql = "UPDATE products SET status = 'rejected'
                WHERE product_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $productId]);
    }

    public function getAllUsers() {
        $sql = "SELECT user_id, full_name, email, phone, role, created_at
                FROM users";
        return $this->db->query($sql)->fetchAll();
    }

}

?>
