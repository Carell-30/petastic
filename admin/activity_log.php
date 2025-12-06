<?php
/**
 * ACTIVITY LOG PAGE
 * Displays all user actions (add, edit, delete products)
 * Shows who did what and when
 */

// Start session for authentication
session_start();

// SECURITY CHECK: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/selection_login_page.php");
    exit;
}

// ROLE CHECK: Only admin can access activity logs
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=" . urlencode("Access denied! Admin only."));
    exit;
}

// Include database connection
require '../config/db.php';

// ===== FETCH ACTIVITY LOGS =====
// Get all activity logs, newest first
$result = $mysqli->query("SELECT al.*, u.username 
                          FROM activity_logs al 
                          LEFT JOIN users u ON al.user_id = u.id 
                          ORDER BY al.created_at DESC 
                          LIMIT 100");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Activity Log - Petastic</title>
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
.navbar-brand i {
    font-size: 1.3em;
}
.navbar-user {
    display: flex;
    align-items: center;
    gap: 15px;
}
.user-info {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #555;
    font-size: 0.95em;
}
.user-info i {
    color: #667eea;
}
.container {
    max-width: 1200px;
    margin: 30px auto;
    background-color: rgba(255, 255, 255, 0.98);
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}
h1 {
    text-align: center;
    color: #667eea;
    margin-bottom: 8px;
    font-size: 2em;
    font-weight: 600;
}
.page-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 10px;
}
.page-title i {
    color: #667eea;
    font-size: 1.8em;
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
.logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
}
.log-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}
.log-table th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 16px;
    text-align: left;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.85em;
}
.log-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f0f0f0;
    background: #fff;
}
.log-table tr:last-child td {
    border-bottom: none;
}
.log-table tr:hover td {
    background-color: #f8f9ff;
}
.action-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.85em;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.action-create {
    background: #d4edda;
    color: #155724;
}
.action-update {
    background: #d1ecf1;
    color: #0c5460;
}
.action-delete {
    background: #f8d7da;
    color: #721c24;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}
.empty-state i {
    font-size: 4em;
    margin-bottom: 20px;
    color: #ddd;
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
        <div class="navbar-user">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?=htmlspecialchars($_SESSION['username'])?></span>
            </div>
            <a class="logout" href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <a href="../index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Dashboard
    </a>
    
    <div class="page-title">
        <i class="fas fa-history"></i>
        <h1>Activity Log</h1>
    </div>
    <div class="subtitle">Track all product changes and user actions</div>

    <?php if ($result && $result->num_rows > 0): ?>
    <table class="log-table">
        <thead>
            <tr>
                <th><i class="fas fa-clock"></i> Date & Time</th>
                <th><i class="fas fa-user"></i> User</th>
                <th><i class="fas fa-bolt"></i> Action</th>
                <th><i class="fas fa-box"></i> Product</th>
                <th><i class="fas fa-info-circle"></i> Details</th>
            </tr>
        </thead>
        <tbody>
            <?php while($log = $result->fetch_assoc()): 
                // Determine action class
                $actionClass = 'action-create';
                $actionIcon = 'plus-circle';
                if ($log['action'] == 'UPDATE') {
                    $actionClass = 'action-update';
                    $actionIcon = 'edit';
                } elseif ($log['action'] == 'DELETE') {
                    $actionClass = 'action-delete';
                    $actionIcon = 'trash';
                }
            ?>
            <tr>
                <td><?=date('M d, Y h:i A', strtotime($log['created_at']))?></td>
                <td><strong><?=htmlspecialchars($log['username'] ?? 'Unknown')?></strong></td>
                <td>
                    <span class="action-badge <?=$actionClass?>">
                        <i class="fas fa-<?=$actionIcon?>"></i>
                        <?=htmlspecialchars($log['action'])?>
                    </span>
                </td>
                <td><?=htmlspecialchars($log['product_name'])?></td>
                <td><?=htmlspecialchars($log['details'] ?? '-')?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-history"></i>
        <p><strong>No activity logs yet</strong></p>
        <p style="color: #bbb; font-size: 0.9em;">Start managing products to see activity history</p>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
