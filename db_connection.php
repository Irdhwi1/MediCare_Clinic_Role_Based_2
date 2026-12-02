
<?php
/**
 * MediCare Clinic Appointment and Queue Management System
 * Central Database Connection
 */

// Database configuration
$host = 'localhost';
$port = '3307';
$dbname = 'medicare_clinic';
$username = 'root';
$password = '';

try {

    // Create PDO database connection
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    // Record the actual error in the PHP error log
    error_log("MediCare Database Connection Error: " . $e->getMessage());

    // Display a general error message
    die("Database connection failed. Please contact the administrator.");

}
?>
