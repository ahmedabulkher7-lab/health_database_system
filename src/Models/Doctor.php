<?php
require_once __DIR__ . '/User.php';

/**
 * Doctor Class
 * 
 * Extends the Base User class. Contains methods specific to the Doctor role,
 * such as managing medical records, adding prescriptions, and retrieving their assigned patients.
 */
class Doctor extends User {
    
    public function __construct() {
        parent::__construct();
        $this->role = 'doctor';
    }

    /**
     * Add a new Medical Record for a patient.
     * Enforces that the record is tied to this specific doctor.
     * 
     * @param int $doctorId ID of the logged-in doctor
     * @param int $patientId ID of the patient
     * @param string $diagnosis Diagnosis details
     * @param string $notes Additional notes
     * @param string $visitDate Date of the visit (Y-m-d)
     * @return bool|int Returns the ID of the inserted record or false on failure
     */
    public function addRecord($doctorId, $patientId, $diagnosis, $notes, $visitDate) {
        $stmt = $this->db->prepare("INSERT INTO medical_records (patient_id, doctor_id, diagnosis, notes, visit_date) VALUES (:patient_id, :doctor_id, :diagnosis, :notes, :visit_date)");
        
        try {
            $result = $stmt->execute([
                ':patient_id' => $patientId,
                ':doctor_id' => $doctorId,
                ':diagnosis' => htmlspecialchars(strip_tags($diagnosis)),
                ':notes' => htmlspecialchars(strip_tags($notes)),
                ':visit_date' => $visitDate
            ]);
            
            if ($result) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Add Record Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update an existing diagnosis/notes.
     * SECURITY: Ensures the doctor updating the record is the one who created it.
     */
    public function updateDiagnosis($recordId, $doctorId, $diagnosis, $notes) {
        $stmt = $this->db->prepare("UPDATE medical_records SET diagnosis = :diagnosis, notes = :notes WHERE id = :id AND doctor_id = :doctor_id");
        return $stmt->execute([
            ':diagnosis' => htmlspecialchars(strip_tags($diagnosis)),
            ':notes' => htmlspecialchars(strip_tags($notes)),
            ':id' => $recordId,
            ':doctor_id' => $doctorId
        ]);
    }

    /**
     * Add a prescription to a medical record.
     * SECURITY: We verify that the record belongs to the doctor first before adding.
     */
    public function addPrescription($recordId, $doctorId, $medication, $dosage, $instructions) {
        // Verify ownership
        $checkStmt = $this->db->prepare("SELECT id FROM medical_records WHERE id = :id AND doctor_id = :doctor_id");
        $checkStmt->execute([':id' => $recordId, ':doctor_id' => $doctorId]);
        
        if ($checkStmt->rowCount() === 0) {
            return false; // Record doesn't exist or doesn't belong to this doctor
        }

        $stmt = $this->db->prepare("INSERT INTO prescriptions (record_id, medication_name, dosage, instructions) VALUES (:record_id, :medication, :dosage, :instructions)");
        return $stmt->execute([
            ':record_id' => $recordId,
            ':medication' => htmlspecialchars(strip_tags($medication)),
            ':dosage' => htmlspecialchars(strip_tags($dosage)),
            ':instructions' => htmlspecialchars(strip_tags($instructions))
        ]);
    }

    /**
     * Get a list of unique patients that this doctor has seen.
     */
    public function getMyPatients($doctorId) {
        $stmt = $this->db->prepare("
            SELECT DISTINCT u.id, u.name, u.email, u.phone 
            FROM users u 
            JOIN medical_records mr ON u.id = mr.patient_id 
            WHERE mr.doctor_id = :doctor_id
        ");
        $stmt->execute([':doctor_id' => $doctorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get recent records added by this doctor (for Dashboard Stats)
     */
    public function getRecentRecords($doctorId, $limit = 5) {
        // Cast $limit to integer to prevent SQL injection in LIMIT clause, though it's safe here
        $limit = (int)$limit;
        $stmt = $this->db->prepare("
            SELECT mr.*, u.name as patient_name 
            FROM medical_records mr 
            JOIN users u ON mr.patient_id = u.id 
            WHERE mr.doctor_id = :doctor_id 
            ORDER BY mr.created_at DESC 
            LIMIT $limit
        ");
        $stmt->execute([':doctor_id' => $doctorId]);
        return $stmt->fetchAll();
    }

    /**
     * Get dashboard stats for Doctor (Bonus Feature)
     */
    public function getDashboardStats($doctorId) {
        $stats = [];
        
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT patient_id) as count FROM medical_records WHERE doctor_id = :doctor_id");
        $stmt->execute([':doctor_id' => $doctorId]);
        $stats['total_patients'] = $stmt->fetch()['count'];

        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM medical_records WHERE doctor_id = :doctor_id");
        $stmt->execute([':doctor_id' => $doctorId]);
        $stats['total_records'] = $stmt->fetch()['count'];
        
        return $stats;
    }
    
    /**
     * Search patients by name or email (Bonus Feature)
     */
    public function searchPatients($query) {
        $searchTerm = "%" . $query . "%";
        $stmt = $this->db->prepare("SELECT id, name, email, phone FROM users WHERE role = 'patient' AND (name LIKE :query1 OR email LIKE :query2)");
        $stmt->execute([':query1' => $searchTerm, ':query2' => $searchTerm]);
        return $stmt->fetchAll();
    }
}
