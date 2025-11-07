<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = null;
    $_SESSION['user_role'] = null;
    $_SESSION['user_name'] = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmConnect - Fresh from Farm to Table</title>
    <link rel="stylesheet" href="<?php echo isset($css_path) ? $css_path : '/assets/css/style.css'; ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="/index.php">
                    <span class="logo-icon">🌾</span>
                    <span class="logo-text">FarmConnect</span>
                </a>
            </div>
            <ul class="nav-menu">
                <li><a href="/index.php" class="nav-link">Home</a></li>
                <li><a href="/buyer/products.php" class="nav-link">Browse Products</a></li>
                
                <?php if ($_SESSION['user_id']): ?>
                    <?php if ($_SESSION['user_role'] === 'farmer'): ?>
                        <li><a href="/farmer/dashboard.php" class="nav-link">Dashboard</a></li>
                        <li><a href="/farmer/add_product.php" class="nav-link btn-primary">Add Product</a></li>
                    <?php elseif ($_SESSION['user_role'] === 'buyer'): ?>
                        <li><a href="/buyer/products.php" class="nav-link">Shop</a></li>
                    <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="/admin/dashboard.php" class="nav-link">Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-user">
                        <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <a href="/logout.php" class="nav-link logout-btn">Logout</a>
                    </li>
                <?php else: ?>
                    <li><a href="/login.php" class="nav-link">Login</a></li>
                    <li><a href="/register.php" class="nav-link btn-primary">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
