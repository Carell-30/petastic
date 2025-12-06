<?php
/**
 * DATABASE CONNECTION FILE
 * This file establishes a connection to the MySQL database
 * It will be included in other files that need database access
 */

// Database connection credentials
$host = "localhost";        // Server where MySQL is running (localhost = this computer)
$user = "root";             // MySQL username (default XAMPP username)
$pass = "";                 // MySQL password (default XAMPP root has empty password)
$dbname = "petastic_db";    // Name of our database

// Create a new MySQL connection using mysqli (MySQL Improved)
// mysqli is more secure than the old mysql extension
$mysqli = new mysqli($host, $user, $pass, $dbname);

// Check if connection was successful
if ($mysqli->connect_errno) {
    // If connection failed, stop the script and show error message
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

// Connection successful! The $mysqli object is now ready to use
?>
