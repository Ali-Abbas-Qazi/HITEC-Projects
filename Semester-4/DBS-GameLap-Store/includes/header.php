<?php
// Determine current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' — GameLap Store' : 'GameLap Store'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a href="index.php" class="logo"><span>GameLap</span> Store</a>
        <nav class="nav-links">
            <a href="index.php" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a>
            <a href="products.php" class="<?php echo $currentPage === 'products' ? 'active' : ''; ?>">Products</a>
            <a href="cart.php" class="cart-link <?php echo $currentPage === 'cart' ? 'active' : ''; ?>">Cart <span class="cart-badge" id="cart-badge">0</span></a>
            <a href="orders.php" class="<?php echo $currentPage === 'orders' ? 'active' : ''; ?>">My Orders</a>
            <a href="admin_orders.php" class="<?php echo strpos($currentPage, 'admin') === 0 ? 'active' : ''; ?>">Admin</a>
        </nav>
    </header>
