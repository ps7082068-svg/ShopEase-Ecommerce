<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$cart = $_SESSION['cart'] ?? [];
$items = []; $total = 0.0;
if ($cart) {
    $ids = array_values(array_filter(array_map('intval', array_keys($cart))));
    if ($ids) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, name, price, image_url, stock FROM products WHERE active=1 AND id IN ($placeholders)");
        $stmt->execute($ids);
        foreach ($stmt->fetchAll() as $product) {
            $quantity = min(max(1, (int)$cart[$product['id']]), max(1, (int)$product['stock']));
            $product['quantity'] = $quantity;
            $product['subtotal'] = (float)$product['price'] * $quantity;
            $total += $product['subtotal'];
            $items[] = $product;
        }
    }
}
$pageTitle = 'Shopping cart';
require __DIR__ . '/includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">YOUR SELECTION</p><h1>Shopping cart</h1></div><a href="index.php" class="text-link">Continue shopping →</a></div>
<?php if (!$items): ?>
    <div class="empty-state"><div class="empty-icon">🛒</div><h2>Your cart is empty</h2><p>Looks like you haven't added anything yet.</p><a class="btn btn-primary" href="index.php">Explore products</a></div>
<?php else: ?>
    <div class="cart-layout">
        <form action="cart_action.php" method="post" class="cart-items">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="update">
            <?php foreach ($items as $item): ?>
                <div class="cart-row">
                    <div class="cart-thumb"><?php if ($item['image_url']): ?><img src="<?= e($item['image_url']) ?>" alt=""><?php else: ?>📦<?php endif; ?></div>
                    <div class="cart-product"><h3><?= e($item['name']) ?></h3><p><?= money((float)$item['price']) ?> each</p>
                        <label>Qty <input type="number" name="quantities[<?= (int)$item['id'] ?>]" min="1" max="<?= max(1,(int)$item['stock']) ?>" value="<?= (int)$item['quantity'] ?>"></label>
                    </div>
                    <strong><?= money((float)$item['subtotal']) ?></strong>
                    <button class="remove-button" type="submit" form="remove-<?= (int)$item['id'] ?>">Remove</button>
                </div>
            <?php endforeach; ?>
            <button class="btn btn-outline" type="submit">Update cart</button>
        </form>
        <?php foreach ($items as $item): ?>
            <form id="remove-<?= (int)$item['id'] ?>" action="cart_action.php" method="post" hidden>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
            </form>
        <?php endforeach; ?>
        <aside class="summary-card"><h2>Order summary</h2><div class="summary-line"><span>Subtotal</span><strong><?= money($total) ?></strong></div><div class="summary-line"><span>Delivery</span><strong>Free</strong></div><hr><div class="summary-line total-line"><span>Total</span><strong><?= money($total) ?></strong></div><button class="btn btn-primary btn-full" type="button" onclick="alert('Checkout is a demo feature and is not connected to a payment gateway.')">Proceed to checkout</button><p class="muted tiny">Demo checkout only. No payment will be collected.</p></aside>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
