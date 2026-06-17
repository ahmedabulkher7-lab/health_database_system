<?php
/**
 * Global Configuration File
 * 
 * Defines constants for database connections and application paths.
 */

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root'); // Change this based on local environment
define('DB_PASS', '');     // Change this based on local environment
define('DB_NAME', 'health_system');

// Define a base path for the application to handle includes securely and easily
define('APP_ROOT', dirname(__DIR__));
