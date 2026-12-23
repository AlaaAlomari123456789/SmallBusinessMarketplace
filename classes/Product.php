
<?php

require_once __DIR__ . "/Database.php";

class Product {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Add product or service
    public function addProduct($storeId, $categoryId, $name, $description, $price, $stock, $image, $itemType) {

        $sql = "INSERT INTO products
                (store_id, category_id, product_name, description,
                 price, stock_quantity, image, item_type)
                VALUES
                (:store_id, :category_id, :product_name, :description,
                 :price, :stock_quantity, :image, :item_type)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':store_id' => $storeId,
            ':category_id' => $categoryId,
            ':product_name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':stock_quantity' => $stock,
            ':image' => $image,
            ':item_type' => $itemType
        ]);
    }

    // Get product by ID
    public function getProductById($productId) {

        $sql = "SELECT * FROM products WHERE product_id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $productId]);

        return $stmt->fetch();
    }

    // Get all products
    public function getAllProducts() {

        $sql = "SELECT * FROM products WHERE status = 'approved'";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Get products by store
    public function getProductsByStore($storeId) {

        $sql = "SELECT * FROM products WHERE store_id = :store_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':store_id' => $storeId]);

        return $stmt->fetchAll();
    }

    // Update product
    public function updateProduct($productId, $name, $description, $price, $stock, $image) {

        $sql = "UPDATE products
                SET product_name = :name,
                    description = :description,
                    price = :price,
                    stock_quantity = :stock,
                    image = :image
                WHERE product_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':stock' => $stock,
            ':image' => $image,
            ':id' => $productId
        ]);
    }

    // Delete product
    public function deleteProduct($productId) {

        $sql = "DELETE FROM products WHERE product_id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $productId]);
    }

    // Approve product
    public function approveProduct($productId) {

        $sql = "UPDATE products
                SET status = 'approved'
                WHERE product_id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $productId]);
    }

    // Reject product
    public function rejectProduct($productId) {

        $sql = "UPDATE products
                SET status = 'rejected'
                WHERE product_id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $productId]);
    }

}

?>
