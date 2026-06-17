<?php
require_once __DIR__ . '/User.php';

/**
 * Patient Class
 * 
 * Extends the Base User class. Contains methods specific to the Patient role,
 * such as retrieving their own medical records and prescriptions.
 * CRITICAL SECURITY: All methods here enforce filtering by the logged-in patient's ID.
 */
class Patient extends User {
    
    public function __construct() {
        parent::__construct();
        $this->role = 'patient';
    }

    /**
     * Get all medical records for the currently logged-in patient.
     * SECURITY: Enforces `patient_id = $_SESSION['user_id']` implicitly via the parameter.
     * Also supports Medical History Tracking (Timeline) by sorting via visit_date DESC.
     * 
     * @param int $patientId The logged-in patient's ID
     * @return array
     */
    public function getMyRecords($patientId) {
        $stmt = $this->db->prepare("
            SELECT mr.*, d.name as doctor_name 
            FROM medical_records mr 
            JOIN users d ON mr.doctor_id = d.id 
            WHERE mr.patient_id = :patient_id 
            ORDER BY mr.visit_date DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all prescriptions attached to a specific medical record.
     * SECURITY: First checks if the record belongs to the patient.
     * 
     * @param int $patientId The logged-in patient's ID
     * @param int $recordId The medical record ID
     * @return array|bool false if unauthorized
     */
    public function getMyPrescriptions($patientId, $recordId) {
        // 1. Verify that this medical record actually belongs to this patient
        $checkStmt = $this->db->prepare("SELECT id FROM medical_records WHERE id = :record_id AND patient_id = :patient_id");
        $checkStmt->execute([
            ':record_id' => $recordId,
            ':patient_id' => $patientId
        ]);

        if ($checkStmt->rowCount() === 0) {
            // Unauthorized or record does not exist
            return false;
        }

        // 2. Fetch prescriptions
        $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE record_id = :record_id ORDER BY prescribed_at DESC");
        $stmt->execute([':record_id' => $recordId]);
        return $stmt->fetchAll();
    }
}
