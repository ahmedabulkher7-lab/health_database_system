<?php
require_once __DIR__ . '/../Database.php';

/**
 * Base User Class
 * 
 * Provides common functionality for all user types (Admin, Doctor, Patient).
 * Handles authentication, registration, and basic profile updates.
 */
class User {
    protected $db;
    
    // Common User Properties
    public $id;
    public $name;
    public $email;
    public $role;

    /**
     * Constructor initializes the PDO database connection via the Singleton pattern.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Register a new user in the system.
     * 
     * @param string $name User's full name
     * @param string $email User's email address
     * @param string $password Plaintext password
     * @param string $role User role (admin, doctor, patient)
     * @param string $phone Optional phone number
     * @return bool True on success, false on failure
     */
    public function register($name, $email, $password, $role, $phone = null) {
        // Hash the password securely using bcrypt
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL statement to prevent SQL injection
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (:name, :email, :password, :role, :phone)");
        
        // Bind parameters and execute
        try {
            return $stmt->execute([
                ':name' => htmlspecialchars(strip_tags($name)),
                ':email' => htmlspecialchars(strip_tags($email)),
                ':password' => $hashed_password,
                ':role' => $role,
                ':phone' => htmlspecialchars(strip_tags($phone))
            ]);
        } catch(PDOException $e) {
            // Handle duplicate email or other DB errors
            error_log("Registration Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Authenticate a user and start a session.
     * 
     * @param string $email User's email
     * @param string $password User's plaintext password
     * @return bool|array Returns user data array on success, false on failure
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        
        $user = $stmt->fetch();

        // Verify if user exists and password matches the hash
        if ($user && password_verify($password, $user['password'])) {
            // Start session and store vital user data
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            // Regenerate ID to prevent session fixation attacks
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            return $user;
        }
        
        return false;
    }

    /**
     * Clear the session and log the user out.
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Unset all session variables
        $_SESSION = array();
        
        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
    }

    /**
     * Update user profile information.
     * 
     * @param int $userId ID of the user to update
     * @param string $name New name
     * @param string $email New email
     * @param string $phone New phone
     * @param string|null $newPassword Optional new password
     * @return bool
     */
    public function updateProfile($userId, $name, $email, $phone, $newPassword = null) {
        $query = "UPDATE users SET name = :name, email = :email, phone = :phone";
        $params = [
            ':name' => htmlspecialchars(strip_tags($name)),
            ':email' => htmlspecialchars(strip_tags($email)),
            ':phone' => htmlspecialchars(strip_tags($phone)),
            ':id' => $userId
        ];

        if (!empty($newPassword)) {
            $query .= ", password = :password";
            $params[':password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $query .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        try {
            $result = $stmt->execute($params);
            
            // Update session data if the currently logged-in user updated their own profile
            if ($result && isset($_SESSION['user_id']) && $_SESSION['user_id'] == $userId) {
                $_SESSION['name'] = $params[':name'];
                $_SESSION['email'] = $params[':email'];
            }
            return $result;
        } catch(PDOException $e) {
            error_log("Update Profile Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get User details by ID
     */
    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id, name, email, role, phone FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
