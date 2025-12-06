<?php
/**
 * ADMIN LOGIN PAGE
 * Handles authentication for shop owners/administrators
 */

// Start session to store user login information
session_start();  

// Include database connection file
require '../config/db.php'; 

// Array to store error messages (if login fails)
$errors = [];     

// Check if form was submitted (user clicked Login button)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get username from form and remove extra spaces
    $username = trim($_POST['username'] ?? '');
    
    // Get password from form and remove extra spaces
    $password = trim($_POST['password'] ?? '');

    // VALIDATION: Check if both fields are filled
    if ($username === '' || $password === '') {
        $errors[] = "Username and password are required.";
    } else {
        // PREPARED STATEMENT: Secure way to query database (prevents SQL injection)
        $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
        
        // Bind the username to the placeholder
        $stmt->bind_param("s", $username);
        
        // Execute the query
        $stmt->execute();
        
        // Get the result from database
        $result = $stmt->get_result();
        
        // Fetch user data as associative array
        $user = $result->fetch_assoc();
        
        // Close the prepared statement
        $stmt->close();

        // Check if user exists AND password matches
        if ($user && $password === $user['password']) {
            
            // LOGIN SUCCESS!
            $_SESSION['user_id'] = $user['id'];     
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect to main dashboard
            header("Location: ../index.php");          
            exit;
            
        } else {
            // LOGIN FAILED
            $errors[] = "Invalid admin credentials.";
        }
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Petastic</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    position: relative;
    overflow: hidden;
}
body::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: moveBackground 20s linear infinite;
}
@keyframes moveBackground {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}
.login-container {
    background-color: rgba(255, 255, 255, 0.98);
    padding: 40px 45px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    width: 420px;
    text-align: center;
    position: relative;
    z-index: 1;
    animation: slideIn 0.5s ease-out;
}
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.back-link {
    position: absolute;
    top: 15px;
    left: 15px;
    color: #28a745;
    text-decoration: none;
    font-size: 0.9em;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}
.back-link:hover {
    color: #20c997;
}
.login-container .logo {
    font-size: 3.5em;
    margin-bottom: 10px;
    color: #28a745;
}
.login-container h1 {
    margin-bottom: 8px;
    color: #28a745;
    font-weight: 700;
    font-size: 1.8em;
}
.login-container h2 {
    margin-bottom: 30px;
    color: #666;
    font-weight: 400;
    font-size: 1em;
}
.error {
    background-color: #f8d7da;
    color: #721c24;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #dc3545;
    font-size: 0.9em;
    text-align: left;
}
form {
    margin-top: 20px;
}
.input-group {
    margin-bottom: 20px;
    text-align: left;
}
.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
    font-size: 0.95em;
}
.input-group label i {
    color: #28a745;
    margin-right: 6px;
}
.input-group input {
    width: 100%;
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    box-sizing: border-box;
    font-size: 0.95em;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
}
.input-group input:focus {
    outline: none;
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}
button {
    width: 100%;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
    padding: 14px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1em;
    margin-top: 10px;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}
button:hover {
    background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}
button i {
    margin-right: 8px;
}
.footer {
    margin-top: 20px;
    font-size: 0.85em;
    color: #999;
}
</style>
</head>
<body>

<div class="login-container">
    <a href="selection_login_page.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    
    <div class="logo">
        <i class="fas fa-user-shield"></i>
    </div>
    <h1>Admin Login</h1>
    <h2>Shop Owner / Administrator Access</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach($errors as $error): ?>
                <div><i class="fas fa-exclamation-circle"></i> <?=htmlspecialchars($error)?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="input-group">
            <label for="username">
                <i class="fas fa-user"></i> Username
            </label>
            <input type="text" name="username" id="username" placeholder="Enter admin username" required autofocus>
        </div>

        <div class="input-group">
            <label for="password">
                <i class="fas fa-lock"></i> Password
            </label>
            <input type="password" name="password" id="password" placeholder="Enter password" required>
        </div>

        <button type="submit">
            <i class="fas fa-sign-in-alt"></i> Login as Admin
        </button>
    </form>

    <div class="footer">
        Petastic Inventory Management System
    </div>
</div>

</body>
</html>
