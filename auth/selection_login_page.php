<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Petastic - Choose Login</title>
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
.container {
    position: relative;
    z-index: 1;
    text-align: center;
    animation: slideIn 0.6s ease-out;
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
.logo {
    font-size: 5em;
    margin-bottom: 20px;
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}
h1 {
    color: white;
    font-size: 2.5em;
    font-weight: 700;
    margin-bottom: 15px;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
}
p {
    color: rgba(255,255,255,0.95);
    font-size: 1.1em;
    margin-bottom: 50px;
    font-weight: 300;
}
.login-options {
    display: flex;
    gap: 30px;
    justify-content: center;
}
.login-card {
    background: rgba(255,255,255,0.98);
    padding: 40px 35px;
    border-radius: 20px;
    width: 280px;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    cursor: pointer;
}
.login-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.login-card .icon {
    font-size: 4em;
    margin-bottom: 20px;
}
.admin-card .icon {
    color: #28a745;
}
.staff-card .icon {
    color: #2196F3;
}
.login-card h2 {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #333;
}
.admin-card h2 {
    color: #28a745;
}
.staff-card h2 {
    color: #2196F3;
}
.login-card .description {
    color: #666;
    font-size: 0.95em;
    margin-bottom: 25px;
    line-height: 1.5;
}
.login-card .btn {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    color: white;
    font-size: 1em;
    transition: all 0.3s ease;
}
.admin-card .btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}
.admin-card .btn:hover {
    background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
}
.staff-card .btn {
    background: linear-gradient(135deg, #2196F3 0%, #00bcd4 100%);
}
.staff-card .btn:hover {
    background: linear-gradient(135deg, #00bcd4 0%, #2196F3 100%);
}
@media screen and (max-width: 768px) {
    .login-options {
        flex-direction: column;
        gap: 20px;
    }
    h1 {
        font-size: 2em;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="logo">🐾</div>
    <h1>Welcome to Petastic</h1>
    <p>Choose your login type to continue</p>
    
    <div class="login-options">
        <a href="admin_login.php" class="login-card admin-card">
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>Admin Login</h2>
            <p class="description">
                For shop owners and administrators with full system access
            </p>
            <div class="btn">
                <i class="fas fa-sign-in-alt"></i> Login as Admin
            </div>
        </a>
        
        <a href="staff_login.php" class="login-card staff-card">
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <h2>Staff Login</h2>
            <p class="description">
                For employees managing inventory and daily operations
            </p>
            <div class="btn">
                <i class="fas fa-sign-in-alt"></i> Login as Staff
            </div>
        </a>
    </div>
</div>
</body>
</html>
