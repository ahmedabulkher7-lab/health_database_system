<?php
require_once __DIR__ . '/User.php';

/**
 * Admin Class
 * 
 * Extends the Base User class. Contains methods specific to the Administrator role,
 * such as managing users (doctors and patients) and retrieving system statistics.
 */
class Admin extends User {
    
    public function __construct() {
        parent::__construct();
        $this->role = 'admin';
    }

    /**
     * Retrieve all users from the system, except the currently logged-in admin.
     * 
     * @param int $currentAdminId To exclude the current admin from the list
     * @return array Array of user records
     */
    public function getUsers($currentAdminId) {
        $stmt = $this->db->prepare("SELECT id, name, email, role, phone, created_at FROM users WHERE id != :id ORDER BY created_at DESC");
        $stmt->execute([':id' => $currentAdminId]);
        return $stmt->fetchAll();
    }

    /**
     * Add a new Doctor to the system.
     */
    public function addDoctor($name, $email, $password, $phone = null) {
        return $this->register($name, $email, $password, 'doctor', $phone);
    }

    /**
     * Add a new Patient to the system.
     */
    public function addPatient($name, $email, $password, $phone = null) {
        return $this->register($name, $email, $password, 'patient', $phone);
    }

    /**
     * Delete a user from the system.
     * Admins cannot delete themselves.
     * 
     * @param int $userId ID of the user to delete
     * @param int $currentAdminId ID of the admin performing the action
     * @return bool
     */
    public function deleteUser($userId, $currentAdminId) {
        // Prevent self-deletion
        if ($userId == $currentAdminId) {
            return false;
        }

        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Get system statistics for the Admin Dashboard (Bonus Feature)
     * 
     * @return array
     */
    public function getDashboardStats() {
        $stats = [];
        
        // Total Users
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $stmt->fetch()['count'];

        // Total Doctors
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'doctor'");
        $stats['total_doctors'] = $stmt->fetch()['count'];

        // Total Patients
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'patient'");
        $stats['total_patients'] = $stmt->fetch()['count'];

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
