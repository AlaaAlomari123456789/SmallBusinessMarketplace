
<?php
require_once __DIR__ . "/Database.php";

class Category {
    private $categoryId;
    private $categoryName;
    private $description;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getCategoryById($categoryId) {
        $sql = "SELECT * FROM categories WHERE category_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $categoryId]);
        return $stmt->fetch();
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        return $this->db->query($sql)->fetchAll();
    }
}
?>
