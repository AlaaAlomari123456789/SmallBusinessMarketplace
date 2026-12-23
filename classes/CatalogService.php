
<?php
require_once __DIR__ . "/Database.php";

class CatalogService {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Add a product or service
    public function addListing($storeId, $categoryId, $name, $description, $price, $stock, $image, $itemType) {
        $sql = "INSERT INTO products
                (store_id, category_id, product_name, description,
                 price, stock_quantity, image, item_type)
                VALUES
                (:store_id, :category_id, :name, :description,
                 :price, :stock, :image, :item_type)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':store_id' => $storeId,
            ':category_id' => $categoryId,
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':stock' => $stock,
            ':image' => $image,
            ':item_type' => $itemType
        ]);
    }

    // Get all approved products and services
    public function getAllListings() {
        $sql = "SELECT * FROM products WHERE status = 'approved'";
        return $this->db->query($sql)->fetchAll();
    }

    // Get listings by category
    public function getListingsByCategory($categoryId) {
        $sql = "SELECT * FROM products
                WHERE category_id = :category_id
                AND status = 'approved'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':category_id' => $categoryId]);

        return $stmt->fetchAll();
    }

    // Search products and services
    public function searchListings($keyword) {
        $sql = "SELECT * FROM products
                WHERE product_name LIKE :keyword
                AND status = 'approved'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);

        return $stmt->fetchAll();
    }
}
?>
