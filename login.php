<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) { header('Location: dashboard.php'); exit; }

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        set_flash('Welcome back, ' . $user['name'] . '!');
        header('Location: dashboard.php'); exit;
    }
    $error = 'Incorrect email or password.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <p class="eyebrow">WELCOME BACK</p><h1>Log in</h1>
        <p class="muted">Access your ShopEase account.</p>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn btn-primary btn-full" type="submit">Log in</button>
        <p class="auth-switch">New to ShopEase? <a href="register.php">Create an account</a></p>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
