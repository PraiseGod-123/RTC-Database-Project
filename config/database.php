<?php
// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // Default XAMPP username
define('DB_PASS', '');        // Default XAMPP password
define('DB_NAME', 'RTCPROJECT');  // Match the database name in your SQL file

// Create database connection
function connectDB()
{
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }

        return $conn;
    } catch (Exception $e) {
        // Log the error
        error_log("Database connection error: " . $e->getMessage());

        // For debugging only - remove in production
        echo "Connection error: " . $e->getMessage();
        exit;
    }
}

// Get database connection
function getDBConnection()
{
    static $conn;
    if ($conn === null) {
        $conn = connectDB();
    }
    return $conn;
}
