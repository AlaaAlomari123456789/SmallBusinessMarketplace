
<?php
require_once __DIR__ . "/Database.php";

class StoreManagementService {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function createStore($ownerId, $storeName, $description, $logo = null) {
        $sql = "INSERT INTO stores
                (owner_id, store_name, description, logo)
                VALUES (:owner_id, :store_name, :description, :logo)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':owner_id' => $ownerId,
            ':store_name' => $storeName,
            ':description' => $description,
            ':logo' => $logo
        ]);
    }

    public function getStoreById($storeId) {
        $sql = "SELECT * FROM stores WHERE store_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $storeId]);

        return $stmt->fetch();
    }

    public function getStoresByOwner($ownerId) {
        $sql = "SELECT * FROM stores WHERE owner_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $ownerId]);

        return $stmt->fetchAll();
    }

    public function updateStore($storeId, $storeName, $description, $logo = null) {
        $sql = "UPDATE stores
                SET store_name = :name,
                    description = :description,
                    logo = :logo
                WHERE store_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $storeName,
            ':description' => $description,
            ':logo' => $logo,
            ':id' => $storeId
        ]);
    }

    public function deleteStore($storeId) {
        $sql = "DELETE FROM stores WHERE store_id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $storeId]);
    }
}
?>
