<?php
$pageTitle = $pageTitle ?? 'ShopEase';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | ShopEase</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php">Shop<span>Ease</span></a>
        <form class="search-form" action="index.php" method="get">
            <input type="search" name="q" placeholder="Search products..." value="<?= e($_GET['q'] ?? '') ?>">
            <button type="submit" aria-label="Search">Search</button>
        </form>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <?php if (is_logged_in()): ?>
                <a href="dashboard.php">My Account</a>
                <a href="cart.php">Cart <span class="cart-count"><?= cart_count() ?></span></a>
                <form action="logout.php" method="post" class="nav-logout">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="link-button">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="nav-register" href="register.php">Register</a>
                <a href="cart.php">Cart <span class="cart-count"><?= cart_count() ?></span></a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
