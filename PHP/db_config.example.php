<?php
/**
 * Database Configuration File - EXAMPLE
 * 
 * Instructions:
 * 1. Copy this file and rename it to 'db_config.php'
 * 2. Update the values below with your database credentials
 * 3. DO NOT commit db_config.php to version control (it's in .gitignore)
 */

// Database connection parameters
define('DB_HOST', 'localhost');           // Database host (usually 'localhost')
define('DB_USER', 'root');                // Your MySQL username
define('DB_PASS', '');                    // Your MySQL password
define('DB_NAME', 'cafe_db');             // Your database name

/**
 * Create and return a database connection
 * 
 * @return mysqli Database connection object
 * @throws Exception if connection fails
 */
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        throw new Exception("Database connection failed. Please check your configuration.");
    }
    
    // Set charset to utf8mb4 for better character support
    $conn->set_charset("utf8mb4");
    
    return $conn;
}
?>
