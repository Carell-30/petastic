<?php
/**
 * CREATE NEW PRODUCT PAGE (CREATE - CRUD)
 * Allows admin to add new products to the inventory
 */

// Start session to check if user is logged in
session_start();

// SECURITY CHECK: Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/selection_login_page.php");
    exit;
}

// ROLE CHECK: Only admin can create new products
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=" . urlencode("Access denied! Only admin can add new products."));
    exit;
}

// Include database connection
require 'config/db.php';

// Array to store validation error messages
$errors = [];

// Check if form was submitted (user clicked Save button)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ===== GET DATA FROM FORM =====
    
    // Get product name and remove extra spaces
    $name = trim($_POST['name'] ?? '');
    
    // Get category (optional field)
    $category = trim($_POST['category'] ?? '');
    
    // Convert quantity to integer (whole number)
    // intval() prevents users from entering "abc" or decimals
    $quantity = intval($_POST['quantity'] ?? 0);
    
    // Convert price to float (decimal number)
    // floatval() allows prices like 99.99
    $price = floatval($_POST['price'] ?? 0);

    // ===== VALIDATION =====
    // Check if product name is filled (required field)
    if ($name === '') $errors[] = "Product name is required.";

    // If no validation errors, save to database
    if (empty($errors)) {
        
        // PREPARED STATEMENT: Safe way to insert data (prevents SQL injection)
        // The ? are placeholders for our values
        $stmt = $mysqli->prepare("INSERT INTO products (name, category, quantity, price) VALUES (?, ?, ?, ?)");
        
        // Bind our variables to the placeholders
        // "ssid" means: string, string, integer, double(float)
        // Order matters: name, category, quantity, price
        $stmt->bind_param("ssid", $name, $category, $quantity, $price);
        
        // Execute the INSERT query
        $stmt->execute();
        
        // Get the ID of the newly created product
        $productId = $mysqli->insert_id;
        
        // Close statement to free resources
        $stmt->close();
        
        // ===== LOG ACTIVITY =====
        // Record this action in activity_logs table
        $logStmt = $mysqli->prepare("INSERT INTO activity_logs (user_id, action, product_name, details) VALUES (?, 'CREATE', ?, ?)");
        $details = "Qty: {$quantity}, Price: ₱" . number_format($price, 2);
        $logStmt->bind_param("iss", $_SESSION['user_id'], $name, $details);
        $logStmt->execute();
        $logStmt->close();
        
        // Redirect back to main page with success message
        header("Location: index.php?success=" . urlencode("Product '{$name}' added successfully!"));
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Petastic</title>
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
    padding: 20px;
  }
  .container {
    max-width: 700px;
    margin: 40px auto;
    background-color: rgba(255, 255, 255, 0.98);
    padding: 40px 45px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
  }
  .breadcrumb {
    margin-bottom: 25px;
    font-size: 0.9em;
    color: #666;
  }
  .breadcrumb a {
    color: #667eea;
    text-decoration: none;
    transition: color 0.2s;
  }
  .breadcrumb a:hover {
    color: #764ba2;
    text-decoration: underline;
  }
  .breadcrumb i {
    margin: 0 8px;
    font-size: 0.7em;
    color: #999;
  }
  .page-header {
    text-align: center;
    margin-bottom: 30px;
  }
  .page-header i {
    font-size: 3em;
    color: #667eea;
    margin-bottom: 15px;
  }
  h1 {
    color: #667eea;
    margin-bottom: 8px;
    font-size: 2em;
    font-weight: 600;
  }
  h2 {
    color: #666;
    font-weight: 400;
    font-size: 1em;
  }
  .errors {
    background: #fee;
    border-left: 4px solid #dc3545;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
  }
  .errors ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .errors li {
    color: #dc3545;
    font-weight: 500;
    font-size: 0.9em;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 5px;
  }
  .errors li::before {
    content: '⚠️';
  }
  form label {
    display: block;
    margin-bottom: 20px;
    font-weight: 500;
    color: #555;
  }
  form label span {
    display: block;
    margin-bottom: 8px;
    font-size: 0.95em;
  }
  form input, form select {
    width: 100%;
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    box-sizing: border-box;
    font-size: 0.95em;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
  }
  form input:focus, form select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  .form-actions {
    display: flex;
    gap: 12px;
    margin-top: 30px;
  }
  button {
    flex: 1;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
    padding: 14px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1em;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
  }
  a.cancel {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
  }
  a.cancel:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
  }
  @media screen and (max-width: 500px) {
    .container {
      padding: 25px 20px;
      margin: 20px auto;
    }
    .form-actions {
      flex-direction: column;
    }
    h1 {
      font-size: 1.6em;
    }
  }
</style>
</head>
<body>
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
      <i class="fas fa-chevron-right"></i>
      <span>Add Product</span>
    </div>
    
    <div class="page-header">
      <i class="fas fa-box"></i>
      <h1>Add New Product</h1>
      <h2>Fill in the details below to add a product to your inventory</h2>
    </div>

    <?php if ($errors): ?>
      <div class="errors">
        <ul>
          <?php foreach($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post">
      <label>
        <span><i class="fas fa-tag"></i> Product Name *</span>
        <input type="text" name="name" placeholder="Enter product name" required>
      </label>

      <label>
        <span><i class="fas fa-list"></i> Category</span>
        <input type="text" name="category" placeholder="e.g., Dog Food, Cat Toys, etc.">
      </label>

      <label>
        <span><i class="fas fa-cubes"></i> Quantity</span>
        <input type="number" name="quantity" min="0" value="0" placeholder="0">
      </label>

      <label>
        <span><i class="fas fa-peso-sign"></i> Price</span>
        <input type="number" step="0.01" name="price" min="0" value="0.00" placeholder="0.00">
      </label>

      <div class="form-actions">
        <button type="submit">
          <i class="fas fa-save"></i> Save Product
        </button>
        <a class="cancel" href="index.php">
          <i class="fas fa-times"></i> Cancel
        </a>
      </div>
    </form>
  </div>
</body>
</html>
