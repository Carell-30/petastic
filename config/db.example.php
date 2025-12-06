<?php
/**
 * DATABASE CONNECTION TEMPLATE
 * 
 * Instructions:
 * 1. Copy this file and rename it to 'db.php'
 * 2. Update the credentials below with your actual database information
 * 3. Never commit db.php to GitHub (it's in .gitignore)
 */

// Database configuration
$host = "localhost";           // Database host (usually 'localhost' for XAMPP)
$username = "root";            // Your MySQL username (default: 'root' for XAMPP)
$password = "";                // Your MySQL password (default: empty for XAMPP)
$database = "petastic_db";     // Database name

// Create connection using mysqli
$conn = new mysqli($host, $username, $password, $database);

// Check if connection was successful
if ($conn->connect_error) {
    // If connection fails, stop execution and show error
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character encoding to UTF-8 (supports special characters)
$conn->set_charset("utf8mb4");

// Connection successful - the $conn variable is now ready to use!
?>
