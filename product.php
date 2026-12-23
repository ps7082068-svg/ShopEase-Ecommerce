<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.active=1");
$stmt->execute([$id ?: 0]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); $pageTitle='Product not found'; require __DIR__.'/includes/header.php'; echo '<div class="empty-state"><h2>Product not found</h2><a href="index.php">Back to shop</a></div>'; require __DIR__.'/includes/footer.php'; exit; }
$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>
<div class="product-detail">
    <div class="detail-image"><?php if ($product['image_url']): ?><img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"><?php else: ?><span>📦</span><?php endif; ?></div>
    <div class="detail-content">
        <span class="product-category"><?= e($product['category_name']) ?></span>
        <h1><?= e($product['name']) ?></h1>
        <p class="detail-price"><?= money((float)$product['price']) ?></p>
        <p><?= e($product['description']) ?></p>
        <p class="stock-note"><?= (int)$product['stock'] > 0 ? 'In stock' : 'Currently out of stock' ?></p>
        <?php if ((int)$product['stock'] > 0): ?>
        <form action="cart_action.php" method="post" class="add-detail-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <label>Quantity <input type="number" name="quantity" min="1" max="<?= (int)$product['stock'] ?>" value="1"></label>
            <button class="btn btn-primary" type="submit">Add to cart</button>
        </form>
        <?php endif; ?>
        <a href="index.php" class="text-link">← Back to products</a>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
