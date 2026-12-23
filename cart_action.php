<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: cart.php'); exit; }
verify_csrf();

$action = $_POST['action'] ?? '';
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
if ($action === 'remove') {
    unset($_SESSION['cart'][$productId ?: 0]);
    set_flash('Item removed from cart.');
} elseif ($action === 'update') {
    foreach (($_POST['quantities'] ?? []) as $id => $quantity) {
        $id = (int)$id; $quantity = max(1, (int)$quantity);
        $check = $pdo->prepare("SELECT stock FROM products WHERE id=? AND active=1");
        $check->execute([$id]); $product = $check->fetch();
        if ($product) $_SESSION['cart'][$id] = min($quantity, (int)$product['stock']);
    }
    set_flash('Cart updated.');
} elseif ($action === 'add' && $productId) {
    $stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id=? AND active=1");
    $stmt->execute([$productId]); $product = $stmt->fetch();
    if ($product && (int)$product['stock'] > 0) {
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        $_SESSION['cart'][$productId] = min((int)$product['stock'], (int)($_SESSION['cart'][$productId] ?? 0) + $quantity);
        set_flash('Product added to your cart.');
    } else set_flash('This product is currently unavailable.', 'warning');
}
header('Location: cart.php');
exit;
