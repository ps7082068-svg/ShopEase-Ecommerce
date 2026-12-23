<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) { session_destroy(); header('Location: login.php'); exit; }

$pageTitle = 'My dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="dashboard-head">
    <div><p class="eyebrow">YOUR ACCOUNT</p><h1>Hello, <?= e($user['name']) ?> 👋</h1><p class="muted">Welcome to your personal shopping dashboard.</p></div>
    <a href="index.php" class="btn btn-primary">Continue shopping</a>
</section>
<div class="dashboard-grid">
    <div class="dashboard-card"><span class="dashboard-icon">👤</span><h3>Account details</h3><p><strong>Name:</strong> <?= e($user['name']) ?></p><p><strong>Email:</strong> <?= e($user['email']) ?></p><p><strong>Member since:</strong> <?= e(date('d M Y', strtotime($user['created_at']))) ?></p></div>
    <a class="dashboard-card dashboard-link" href="cart.php"><span class="dashboard-icon">🛒</span><h3>Shopping cart</h3><p>You have <?= cart_count() ?> item(s) in your cart.</p><span class="text-link">View cart →</span></a>
    <a class="dashboard-card dashboard-link" href="index.php"><span class="dashboard-icon">🔎</span><h3>Explore products</h3><p>Browse categories and discover products.</p><span class="text-link">Start shopping →</span></a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
