<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Online Shopping';
$categoriesStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $categoriesStmt->fetchAll();

$q = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.active = 1";
$params = [];
if ($q !== '') {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}
if ($categoryId) {
    $sql .= " AND p.category_id = ?";
    $params[] = $categoryId;
}
$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">EVERYDAY SHOPPING, MADE EASY</p>
        <h1>Find something<br>you'll love.</h1>
        <p>Explore useful products across your favourite categories.</p>
        <a class="btn btn-primary" href="#products">Shop now</a>
    </div>
    <div class="hero-art"><span>🛍️</span><small>Good finds. Great prices.</small></div>
</section>

<section class="section-heading">
    <div><p class="eyebrow">BROWSE</p><h2>Shop by category</h2></div>
</section>
<div class="category-list">
    <a class="category-chip <?= !$categoryId ? 'active' : '' ?>" href="index.php">All products</a>
    <?php foreach ($categories as $category): ?>
        <a class="category-chip <?= (int)$categoryId === (int)$category['id'] ? 'active' : '' ?>"
           href="index.php?category=<?= (int)$category['id'] ?>"><?= e($category['name']) ?></a>
    <?php endforeach; ?>
</div>

<section id="products">
    <div class="section-heading">
        <div><p class="eyebrow">OUR COLLECTION</p><h2><?= $q !== '' ? 'Search results' : 'Popular products' ?></h2></div>
        <span class="muted"><?= count($products) ?> product(s)</span>
    </div>
    <?php if (!$products): ?>
        <div class="empty-state"><h3>No products found</h3><p>Try another search or category.</p><a href="index.php" class="btn btn-outline">View all products</a></div>
    <?php else: ?>
        <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <a class="product-image" href="product.php?id=<?= (int)$product['id'] ?>">
                    <?php if ($product['image_url']): ?>
                        <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                    <?php else: ?><span>📦</span><?php endif; ?>
                </a>
                <div class="product-info">
                    <span class="product-category"><?= e($product['category_name']) ?></span>
                    <h3><a href="product.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></h3>
                    <p class="product-description"><?= e($product['description']) ?></p>
                    <div class="product-bottom"><strong><?= money((float)$product['price']) ?></strong>
                        <form action="cart_action.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                            <button class="btn btn-small btn-primary" type="submit">Add to cart</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
