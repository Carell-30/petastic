<?php
/**
 * LOGOUT FUNCTIONALITY
 * This file logs out the user by destroying their session
 * and redirects them back to the login page
 */

// Start the session (required to access and destroy session data)
session_start();

// Clear all session variables (removes user_id, username, etc.)
// This makes $_SESSION an empty array
$_SESSION = [];

// Completely destroy the session from the server
// This removes the session file from the server's storage
session_destroy();

// Redirect user back to the login page
// header() sends an HTTP redirect command to the browser
header("Location: selection_login_page.php");

// Stop script execution after redirect (important!)
// Prevents any code below from running
exit;
?>
