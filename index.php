<?php
/**
 * MAIN DASHBOARD / INDEX PAGE (READ - CRUD)
 * Displays all products in inventory with search functionality
 * Shows statistics and allows access to create/edit/delete operations
 */

// Start session to access logged-in user information
session_start();

// SECURITY CHECK: If user is not logged in, redirect to login page
// isset() checks if a variable exists
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/selection_login_page.php");
    exit; // Stop script execution
}

// Include database connection
require 'config/db.php';

// GET SEARCH TERM from URL (if user searched for something)
// Example: index.php?search=dog food
$search = trim($_GET['search'] ?? '');

// ===== GET FILTER AND SORT PARAMETERS =====
$stockFilter = $_GET['stock'] ?? 'all';  // all, in-stock, low-stock, out-of-stock
$sortBy = $_GET['sort'] ?? 'id';  // id, name, quantity, price, date_added
$sortOrder = $_GET['order'] ?? 'DESC';  // ASC or DESC

// Validate sort parameters to prevent SQL injection
$allowedSortColumns = ['id', 'name', 'quantity', 'price', 'date_added'];
$sortBy = in_array($sortBy, $allowedSortColumns) ? $sortBy : 'id';
$sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

// ===== CALCULATE STATISTICS =====

// Count total number of products in database
$totalProducts = $mysqli->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];

// Calculate total inventory value (quantity × price for all products)
$totalValue = $mysqli->query("SELECT SUM(quantity*price) as total FROM products WHERE quantity>0 AND price>0")->fetch_assoc()['total'];

// Convert to float to ensure it's a number (could be NULL if no products)
$totalValue = (float)$totalValue;

// Count low stock items (quantity <= 10)
$lowStockCount = $mysqli->query("SELECT COUNT(*) as count FROM products WHERE quantity <= 10 AND quantity > 0")->fetch_assoc()['count'];

// Count out of stock items (quantity = 0)
$outOfStockCount = $mysqli->query("SELECT COUNT(*) as count FROM products WHERE quantity = 0")->fetch_assoc()['count'];

// ===== FETCH PRODUCTS FROM DATABASE =====

// Build WHERE clause based on filters
$whereConditions = [];
$params = [];
$paramTypes = '';

// Search filter
if ($search) {
    $whereConditions[] = "(name LIKE ? OR category LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $paramTypes .= 'ss';
}

// Stock filter
if ($stockFilter === 'in-stock') {
    $whereConditions[] = "quantity > 10";
} elseif ($stockFilter === 'low-stock') {
    $whereConditions[] = "quantity <= 10 AND quantity > 0";
} elseif ($stockFilter === 'out-of-stock') {
    $whereConditions[] = "quantity = 0";
}

// Build final query
$whereClause = count($whereConditions) > 0 ? "WHERE " . implode(" AND ", $whereConditions) : "";
$query = "SELECT * FROM products $whereClause ORDER BY $sortBy $sortOrder";

// Execute query
if (count($params) > 0) {
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param($paramTypes, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query($query);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Petastic Shop Inventory</title>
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
.welcome {
    text-align: center;
    margin-bottom: 25px;
    font-size: 1em;
    color: #666;
    font-weight: 300;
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
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    transform: translate(30%, -30%);
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}
.stat-content {
    position: relative;
    z-index: 1;
}
.stat-icon {
    font-size: 2.5em;
    margin-bottom: 10px;
    opacity: 0.9;
}
.stat-card h3 {
    margin: 0;
    font-size: 0.9em;
    font-weight: 400;
    opacity: 0.95;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.stat-card p {
    margin: 8px 0 0 0;
    font-size: 2em;
    font-weight: 700;
}
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
    flex-wrap: wrap;
}
form.search-form {
    display: flex;
    gap: 10px;
    flex: 1;
    max-width: 400px;
}
form.search-form input[type="text"] {
    flex: 1;
    padding: 10px 15px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    font-size: 0.95em;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
}
form.search-form input[type="text"]:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}
form.search-form button {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}
form.search-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* ===== FILTER BAR ===== */
.filter-bar {
    display: flex;
    gap: 20px;
    align-items: center;
    margin-bottom: 25px;
    padding: 15px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-group label {
    font-size: 0.9em;
    color: #555;
    font-weight: 500;
    white-space: nowrap;
}

.filter-group select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 2px solid #e0e0e0;
    font-family: 'Poppins', sans-serif;
    font-size: 0.9em;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}

.filter-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.filter-group select:hover {
    border-color: #667eea;
}
table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    margin-bottom: 20px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    background: #fff;
}
th, td {
    padding: 16px;
    text-align: left;
}
th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.85em;
}
tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s ease;
}
tbody tr:last-child {
    border-bottom: none;
}
tbody tr:hover {
    background-color: #f8f9ff;
    transform: scale(1.01);
}
td {
    color: #555;
    font-size: 0.95em;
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
.empty-state p {
    font-size: 1.1em;
    margin-bottom: 10px;
}
a.button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}
a.button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}
a.edit {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #007bff;
    padding: 8px 14px;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    margin-right: 5px;
    transition: all 0.2s ease;
    font-size: 0.9em;
}
a.edit:hover {
    background: #0056b3;
    transform: scale(1.05);
}
a.del {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #dc3545;
    padding: 8px 14px;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.9em;
}
a.del:hover {
    background: #c82333;
    transform: scale(1.05);
}
a.logout {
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
a.logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
}

/* ===== LOW STOCK INDICATORS ===== */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75em;
    font-weight: 600;
    margin-top: 5px;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffc107;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #dc3545;
}

tr.low-stock {
    background-color: #fff8e1 !important;
}

tr.out-of-stock {
    background-color: #ffebee !important;
}

tr.low-stock:hover {
    background-color: #fff3cd !important;
}

tr.out-of-stock:hover {
    background-color: #f8d7da !important;
}

@media screen and (max-width: 768px) {
    .navbar-content {
        padding: 0 20px;
    }
    .navbar-brand {
        font-size: 1.2em;
    }
    .container {
        margin: 20px;
        padding: 20px;
    }
    .stats {
        grid-template-columns: 1fr;
    }
    .action-bar {
        flex-direction: column;
        align-items: stretch;
    }
    form.search-form {
        max-width: 100%;
    }
    table {
        font-size: 0.85em;
    }
    th, td {
        padding: 10px 8px;
    }
    .stat-card {
        padding: 20px;
    }
    h1 {
        font-size: 1.5em;
    }
}
</style>
</head>
<body>
<nav class="navbar">
    <div class="navbar-content">
        <a href="index.php" class="navbar-brand">
            <i class="fas fa-paw"></i>
            Petastic
        </a>
        <div class="navbar-user">
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin/activity_log.php" style="display: flex; align-items: center; gap: 6px; padding: 8px 16px; background: #667eea; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 500; font-size: 0.9em; margin-right: 10px; transition: all 0.3s ease;">
                <i class="fas fa-history"></i>
                Activity Log
            </a>
            <a href="admin/staff.php" style="display: flex; align-items: center; gap: 6px; padding: 8px 16px; background: #17a2b8; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 500; font-size: 0.9em; margin-right: 10px; transition: all 0.3s ease;">
                <i class="fas fa-users"></i>
                Manage Staff
            </a>
            <?php endif; ?>
            <div class="user-info">
                <i class="fas fa-<?=$_SESSION['role'] === 'admin' ? 'user-shield' : 'user'?>"></i>
                <span><?=htmlspecialchars($_SESSION['username'])?></span>
                <span style="background: <?=$_SESSION['role'] === 'admin' ? '#28a745' : '#17a2b8'?>; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 0.75em; margin-left: 6px; font-weight: 600;">
                    <?=strtoupper($_SESSION['role'])?>
                </span>
            </div>
            <a class="logout" href="auth/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="page-title">
        <i class="fas fa-box-open"></i>
        <h1>Inventory Management</h1>
    </div>
    <div class="welcome">Manage your pet shop products and track inventory</div>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-content">
          <div class="stat-icon"><i class="fas fa-boxes"></i></div>
          <h3>Total Products</h3>
          <p><?=$totalProducts?></p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-content">
          <div class="stat-icon"><i class="fas fa-peso-sign"></i></div>
          <h3>Inventory Value</h3>
          <p>₱<?=number_format($totalValue,2)?></p>
        </div>
      </div>
      <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
        <div class="stat-content">
          <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
          <h3>Low Stock</h3>
          <p><?=$lowStockCount?></p>
        </div>
      </div>
      <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
        <div class="stat-content">
          <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
          <h3>Out of Stock</h3>
          <p><?=$outOfStockCount?></p>
        </div>
      </div>
    </div>

    <div class="action-bar">
        <form class="search-form" method="get">
            <input type="text" name="search" placeholder="Search by name or category..." value="<?=htmlspecialchars($search)?>">
            <button type="submit">
                <i class="fas fa-search"></i>
                Search
            </button>
        </form>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <a class="button" href="create.php">
            <i class="fas fa-plus-circle"></i>
            Add Product
        </a>
        <?php endif; ?>
    </div>

    <div class="filter-bar">
        <div class="filter-group">
            <label><i class="fas fa-filter"></i> Filter by Stock:</label>
            <select id="stockFilter" onchange="applyFilters()">
                <option value="all" <?=$stockFilter === 'all' ? 'selected' : ''?>>All Products</option>
                <option value="in-stock" <?=$stockFilter === 'in-stock' ? 'selected' : ''?>>In Stock (>10)</option>
                <option value="low-stock" <?=$stockFilter === 'low-stock' ? 'selected' : ''?>>Low Stock (≤10)</option>
                <option value="out-of-stock" <?=$stockFilter === 'out-of-stock' ? 'selected' : ''?>>Out of Stock</option>
            </select>
        </div>
        <div class="filter-group">
            <label><i class="fas fa-sort"></i> Sort by:</label>
            <select id="sortBy" onchange="applyFilters()">
                <option value="id" <?=$sortBy === 'id' ? 'selected' : ''?>>ID</option>
                <option value="name" <?=$sortBy === 'name' ? 'selected' : ''?>>Name</option>
                <option value="quantity" <?=$sortBy === 'quantity' ? 'selected' : ''?>>Quantity</option>
                <option value="price" <?=$sortBy === 'price' ? 'selected' : ''?>>Price</option>
                <option value="date_added" <?=$sortBy === 'date_added' ? 'selected' : ''?>>Date Added</option>
            </select>
            <select id="sortOrder" onchange="applyFilters()" style="width: auto;">
                <option value="ASC" <?=$sortOrder === 'ASC' ? 'selected' : ''?>>↑ Ascending</option>
                <option value="DESC" <?=$sortOrder === 'DESC' ? 'selected' : ''?>>↓ Descending</option>
            </select>
        </div>
    </div>

    <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th><i class="fas fa-hashtag"></i> ID</th>
          <th><i class="fas fa-tag"></i> Name</th>
          <th><i class="fas fa-list"></i> Category</th>
          <th><i class="fas fa-cubes"></i> Quantity</th>
          <th><i class="fas fa-peso-sign"></i> Price</th>
          <th><i class="fas fa-calendar"></i> Date Added</th>
          <th><i class="fas fa-cog"></i> Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): 
          // Determine stock status
          $stockClass = '';
          $stockBadge = '';
          if ($row['quantity'] == 0) {
              $stockClass = 'out-of-stock';
              $stockBadge = '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Out of Stock</span>';
          } elseif ($row['quantity'] <= 10) {
              $stockClass = 'low-stock';
              $stockBadge = '<span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> Low Stock</span>';
          }
        ?>
        <tr class="<?=$stockClass?>">
          <td><strong>#<?=htmlspecialchars($row['id'])?></strong></td>
          <td>
            <?=htmlspecialchars($row['name'])?>
            <?php if ($stockBadge): ?>
              <br><?=$stockBadge?>
            <?php endif; ?>
          </td>
          <td><span style="background: #f0f0f0; padding: 4px 10px; border-radius: 12px; font-size: 0.85em;"><?=htmlspecialchars($row['category'] ?: 'Uncategorized')?></span></td>
          <td>
            <strong style="<?=$row['quantity'] == 0 ? 'color: #dc3545;' : ($row['quantity'] <= 10 ? 'color: #ffc107;' : '')?>"><?=htmlspecialchars($row['quantity'])?></strong>
          </td>
          <td><strong>₱<?=number_format($row['price'],2)?></strong></td>
          <td><?=date('M d, Y', strtotime($row['date_added']))?></td>
          <td>
            <a class="edit" href="edit.php?id=<?= $row['id'] ?>">
                <i class="fas fa-edit"></i> <?=$_SESSION['role'] === 'staff' ? 'Update Stock' : 'Edit'?>
            </a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a class="del" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">
                <i class="fas fa-trash"></i> Delete
            </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <p><strong>No products found</strong></p>
        <p style="color: #bbb; font-size: 0.9em;">Start by adding your first product to the inventory</p>
    </div>
    <?php endif; ?>
</div>

<script>
// ===== TOAST NOTIFICATION SYSTEM =====
function showToast(type, title, message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    // Set icon based on type
    let icon = 'check-circle';
    if (type === 'error') icon = 'exclamation-circle';
    if (type === 'warning') icon = 'exclamation-triangle';
    
    // Build toast HTML
    toast.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <span class="toast-close" onclick="this.parentElement.remove()">&times;</span>
    `;
    
    // Add to page
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// Check URL parameters for messages
window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('success')) {
        const message = urlParams.get('success');
        showToast('success', 'Success!', message);
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.has('error')) {
        const message = urlParams.get('error');
        showToast('error', 'Error!', message);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

// ===== FILTER AND SORT FUNCTION =====
function applyFilters() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Get filter values
    const stockFilter = document.getElementById('stockFilter').value;
    const sortBy = document.getElementById('sortBy').value;
    const sortOrder = document.getElementById('sortOrder').value;
    
    // Build new URL with filters
    const params = [];
    
    // Keep search term if exists
    const search = urlParams.get('search');
    if (search) params.push(`search=${encodeURIComponent(search)}`);
    
    // Add filter parameters
    if (stockFilter !== 'all') params.push(`stock=${stockFilter}`);
    params.push(`sort=${sortBy}`);
    params.push(`order=${sortOrder}`);
    
    // Redirect to filtered URL
    window.location.href = 'index.php' + (params.length > 0 ? '?' + params.join('&') : '');
}
</script>

</body>
</html>
