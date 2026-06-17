<?php
require_once __DIR__ . '/../Database.php';

/**
 * Prescription Class
 * 
 * Represents a Prescription entity.
 */
class Prescription {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get prescriptions by record ID.
     * Note: Access control (security) is typically handled by the Doctor/Patient models 
     * before delegating to this or displaying.
     * 
     * @param int $recordId
     * @return array
     */
    public function getByRecord($recordId) {
        $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE record_id = :record_id ORDER BY prescribed_at DESC");
        $stmt->execute([':record_id' => $recordId]);
        return $stmt->fetchAll();
    }
}
