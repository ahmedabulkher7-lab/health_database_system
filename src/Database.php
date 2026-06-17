<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Database Singleton Class
 * 
 * Ensures only one PDO connection instance is created throughout the application's lifecycle.
 * This pattern minimizes overhead and avoids multiple connections to the MySQL server.
 */
class Database {
    // Hold the class instance
    private static $instance = null;
    
    // Hold the PDO connection object
    private $conn;

    /**
     * Private constructor to prevent direct object creation via 'new'.
     * Inside, we establish the PDO connection using credentials from config.
     */
    private function __construct() {
        // Build the Data Source Name (DSN)
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        
        try {
            // Initialize PDO connection
            $this->conn = new PDO($dsn, DB_USER, DB_PASS);
            
            // Set error mode to exception so we can catch SQL errors
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set default fetch mode to associative array for easier data handling
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            // If connection fails, terminate script and show error (in production, log this instead)
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}

    /**
     * Prevent un-serializing of the instance
     */
    public function __wakeup() {}

    /**
     * The method to get the singleton instance.
     * 
     * @return Database The single instance of this class.
     */
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retrieve the PDO connection object.
     * 
     * @return PDO The active PDO connection.
     */
    public function getConnection() {
        return $this->conn;
    }
}
