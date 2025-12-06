<?php
/**
 * STAFF MANAGEMENT PAGE
 * Allows admin to view all staff accounts
 * Note: Staff registration has been removed - only one staff account exists
 */

// Start session for authentication
session_start();

// SECURITY CHECK: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/selection_login_page.php");
    exit;
}

// ROLE CHECK: Only admin can access staff management
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=" . urlencode("Access denied! Admin only."));
    exit;
}

// Include database connection
require '../config/db.php';

// Handle user actions
$message = '';
$messageType = '';

// ===== DELETE USER =====
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    
    // Don't allow deleting yourself
    if ($deleteId != $_SESSION['user_id']) {
        $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $deleteId);
        $stmt->execute();
        $stmt->close();
        
        header("Location: staff.php?success=" . urlencode("User deleted successfully!"));
        exit;
    } else {
        $message = "You cannot delete your own account!";
        $messageType = "error";
    }
}

// ===== FETCH ALL USERS =====
$users = $mysqli->query("SELECT id, username, role, full_name, created_at FROM users ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management - Petastic</title>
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
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    color: #333;
}
.navbar {
    background: rgba(255, 255, 255, 0.98);
    padding: 15px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.navbar-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.5em;
    font-weight: 700;
    color: #667eea;
    text-decoration: none;
}
.container {
    max-width: 1000px;
    margin: 30px auto;
    background-color: rgba(255, 255, 255, 0.98);
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}
h1 {
    color: #667eea;
    margin-bottom: 8px;
    font-size: 2em;
    font-weight: 600;
    text-align: center;
}
.subtitle {
    text-align: center;
    margin-bottom: 25px;
    font-size: 1em;
    color: #666;
    font-weight: 300;
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    margin-bottom: 20px;
}
.back-btn:hover {
    background: #5a6268;
    transform: translateY(-2px);
}
.add-user-form {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 30px;
}
.add-user-form h3 {
    color: #667eea;
    margin-bottom: 15px;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.form-group label {
    font-size: 0.9em;
    font-weight: 500;
    color: #555;
}
.form-group input,
.form-group select {
    padding: 10px 14px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    font-family: 'Poppins', sans-serif;
    font-size: 0.95em;
    transition: all 0.3s ease;
}
.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}
.btn-add {
    padding: 10px 24px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}
.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
}
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}
th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 16px;
    text-align: left;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.85em;
}
td {
    padding: 14px 16px;
    border-bottom: 1px solid #f0f0f0;
    background: #fff;
}
tr:last-child td {
    border-bottom: none;
}
tr:hover td {
    background-color: #f8f9ff;
}
.role-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.85em;
    font-weight: 600;
}
.role-admin {
    background: #d4edda;
    color: #155724;
}
.role-staff {
    background: #d1ecf1;
    color: #0c5460;
}
.btn-delete {
    padding: 6px 12px;
    background: #dc3545;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9em;
    transition: all 0.2s;
}
.btn-delete:hover {
    background: #c82333;
    transform: scale(1.05);
}
.alert {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}
.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}
.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}
.logout {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.9em;
}
@media screen and (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-content">
        <a href="../index.php" class="navbar-brand">
            <i class="fas fa-paw"></i>
            Petastic
        </a>
        <a class="logout" href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</nav>

<div class="container">
    <a href="../index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Dashboard
    </a>
    
    <h1><i class="fas fa-users"></i> Staff Management</h1>
    <div class="subtitle">View all system users and their roles</div>

    <?php if ($message): ?>
        <div class="alert alert-<?=$messageType?>">
            <i class="fas fa-<?=$messageType === 'success' ? 'check-circle' : 'exclamation-circle'?>"></i>
            <?=htmlspecialchars($message)?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?=htmlspecialchars($_GET['success'])?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th><i class="fas fa-hashtag"></i> ID</th>
                <th><i class="fas fa-user-circle"></i> Full Name</th>
                <th><i class="fas fa-id-badge"></i> Username</th>
                <th><i class="fas fa-shield-alt"></i> Role</th>
                <th><i class="fas fa-calendar"></i> Created</th>
                <th><i class="fas fa-cog"></i> Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = $users->fetch_assoc()): ?>
            <tr>
                <td><strong>#<?=$user['id']?></strong></td>
                <td>
                    <i class="fas fa-user-circle"></i>
                    <?=htmlspecialchars($user['full_name'] ?: 'N/A')?>
                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                        <span style="color: #667eea; font-size: 0.85em;"> (You)</span>
                    <?php endif; ?>
                </td>
                <td>
                    <i class="fas fa-id-badge"></i>
                    <?=htmlspecialchars($user['username'])?>
                </td>
                <td>
                    <span class="role-badge role-<?=$user['role']?>">
                        <i class="fas fa-<?=$user['role'] === 'admin' ? 'user-shield' : 'user'?>"></i>
                        <?=ucfirst($user['role'])?>
                    </span>
                </td>
                <td><?=date('M d, Y', strtotime($user['created_at']))?></td>
                <td>
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <button onclick="if(confirm('Delete this user?')) window.location.href='staff.php?delete=<?=$user['id']?>'" class="btn-delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    <?php else: ?>
                        <span style="color: #999; font-size: 0.9em;">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
