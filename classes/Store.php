
<?php
require_once __DIR__ . "/Database.php";

class Store {
    private $storeId;
    private $ownerId;
    private $storeName;
    private $description;
    private $logo;
    private $status;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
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

    public function getApprovedStores() {
        $sql = "SELECT * FROM stores WHERE status = 'approved'";
        return $this->db->query($sql)->fetchAll();
    }
}
?>
