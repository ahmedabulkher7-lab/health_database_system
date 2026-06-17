<?php
/**
 * AuthMiddleware Class
 * 
 * Advanced Role-Based Access Control (Bonus Feature)
 * This class acts as a middleware to check user permissions before executing page logic.
 * It prevents unauthorized access programmatically.
 */
class AuthMiddleware {
    
    /**
     * Check if the user is authenticated.
     * If not, redirect to login page.
     */
    public static function checkAuthenticated() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header("Location: /health_database_system/public/login.php");
            exit();
        }
    }

    /**
     * Check if the logged-in user has the required role.
     * If not, redirect to their appropriate dashboard or a 403 page.
     * 
     * @param string|array $allowedRoles Single role string or array of allowed roles
     */
    public static function checkRole($allowedRoles) {
        self::checkAuthenticated();

        $userRole = $_SESSION['role'];

        // If $allowedRoles is a string, convert to array for consistent checking
        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }

        if (!in_array($userRole, $allowedRoles)) {
            // User does not have permission, redirect based on their actual role
            self::redirectBasedOnRole($userRole);
            exit();
        }
    }

    /**
     * Helper to redirect users to their correct dashboard.
     */
    public static function redirectBasedOnRole($role) {
        switch ($role) {
            case 'admin':
                header("Location: /health_database_system/public/admin/dashboard.php");
                break;
            case 'doctor':
                header("Location: /health_database_system/public/doctor/dashboard.php");
                break;
            case 'patient':
                header("Location: /health_database_system/public/patient/dashboard.php");
                break;
            default:
                header("Location: /health_database_system/public/login.php");
                break;
        }
        exit();
    }
    
    /**
     * Guest Only (e.g. Login, Register)
     * If already logged in, redirect them to their dashboard
     */
    public static function checkGuest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {
            self::redirectBasedOnRole($_SESSION['role']);
            exit();
        }
    }
}
