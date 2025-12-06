<?php
/**
 * DELETE PRODUCT PAGE (DELETE - CRUD)
 * Shows confirmation page before permanently deleting a product
 * This prevents accidental deletions
 */

// Start session for authentication
session_start();

// SECURITY CHECK: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/selection_login_page.php");
    exit;
}

// ROLE CHECK: Only admin can delete products
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=" . urlencode("Access denied! Only admin can delete products."));
    exit;
}

// Include database connection
require 'config/db.php';

// ===== GET PRODUCT ID FROM URL =====
// Example: delete.php?id=5
// Convert to integer for security
$id = intval($_GET['id'] ?? 0);

// Validate ID - must be positive number
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// ===== FETCH PRODUCT INFO =====
// We need the product name to show in confirmation message
$stmt = $mysqli->prepare("SELECT name FROM products WHERE id = ?");

// "i" means integer parameter
$stmt->bind_param("i", $id);

// Execute query
$stmt->execute();

// Get result
$res = $stmt->get_result();

// Fetch product data
$product = $res->fetch_assoc();

// Close statement
$stmt->close();

// If product doesn't exist, redirect to main page
if (!$product) {
    header("Location: index.php");
    exit;
}

// ===== PROCESS DELETION =====
// Only delete if user confirmed (clicked Delete button in form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Store product name before deletion
    $productName = $product['name'];
    
    // PREPARED STATEMENT for DELETE query
    // WHERE id=? ensures we only delete THIS specific product
    $stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    
    // Bind the product ID
    $stmt->bind_param("i", $id);
    
    // Execute the DELETE query - product is now permanently removed!
    $stmt->execute();
    
    // Close statement
    $stmt->close();
    
    // ===== LOG ACTIVITY =====
    // Record this action in activity_logs table
    $logStmt = $mysqli->prepare("INSERT INTO activity_logs (user_id, action, product_name, details) VALUES (?, 'DELETE', ?, 'Product removed from inventory')");
    $logStmt->bind_param("is", $_SESSION['user_id'], $productName);
    $logStmt->execute();
    $logStmt->close();
    
    // Redirect back to main page with success message
    header("Location: index.php?success=" . urlencode("Product '{$productName}' deleted successfully!"));
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Product - Petastic</title>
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.container {
    max-width: 500px;
    width: 100%;
    background: rgba(255,255,255,0.98);
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    text-align: center;
}
.icon {
    font-size: 4em;
    color: #dc3545;
    margin-bottom: 20px;
}
h1 {
    color: #dc3545;
    margin-bottom: 10px;
    font-size: 1.8em;
    font-weight: 600;
}
p {
    margin-bottom: 30px;
    color: #555;
    font-size: 1.1em;
    line-height: 1.5;
}
p strong {
    color: #333;
    font-weight: 600;
}
.buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}
button, .cancel-btn {
    padding: 14px 30px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1em;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.delete-btn {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}
.delete-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
}
.cancel-btn {
    background: #6c757d;
    color: #fff;
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}
.cancel-btn:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
}
</style>
</head>
<body>
  <div class="container">
    <div class="icon">
      <i class="fas fa-exclamation-triangle"></i>
    </div>
    <h1>Delete Product</h1>
    <p>Are you sure you want to delete <strong><?=htmlspecialchars($product['name'])?></strong>? This action cannot be undone.</p>
    <form method="post" style="display: inline;">
      <div class="buttons">
        <button type="submit" class="delete-btn">
          <i class="fas fa-trash"></i> Yes, Delete
        </button>
        <a href="index.php" class="cancel-btn">
          <i class="fas fa-times"></i> Cancel
        </a>
      </div>
    </form>
  </div>
</body>
</html>
