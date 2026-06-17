<?php
require_once __DIR__ . '/../Database.php';

/**
 * MedicalRecord Class
 * 
 * Represents a Medical Record entity. Handles CRUD operations with role checks.
 */
class MedicalRecord {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get a specific medical record.
     * Enforces role checks:
     * - If doctor: must be the doctor who created it.
     * - If patient: must be the patient it belongs to.
     * 
     * @param int $recordId
     * @param int $userId
     * @param string $userRole
     * @return array|bool
     */
    public function getRecord($recordId, $userId, $userRole) {
        $query = "SELECT mr.*, p.name as patient_name, d.name as doctor_name 
                  FROM medical_records mr 
                  JOIN users p ON mr.patient_id = p.id 
                  JOIN users d ON mr.doctor_id = d.id 
                  WHERE mr.id = :record_id";
        
        // Add security constraints based on role
        if ($userRole === 'doctor') {
            $query .= " AND mr.doctor_id = :user_id";
        } else if ($userRole === 'patient') {
            $query .= " AND mr.patient_id = :user_id";
        } else {
            // If admin or other, deny access (Admins shouldn't read clinical notes typically, but adjust if needed)
            return false; 
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':record_id' => $recordId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch();
    }
}
