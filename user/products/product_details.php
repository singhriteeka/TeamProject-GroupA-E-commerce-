<?php
require_once __DIR__ . '/../../config/database.php';
$pdo = getDBConnection();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: ' . BASE_URL . '/user/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ' . BASE_URL . '/user/index.php');
    exit;
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => (float)$product['price'],
            'image_url' => $product['image_url'],
            'quantity' => $quantity
        ];
    }

    setFlashMessage('success', 'Added ' . $quantity . ' &times; <strong>' . sanitize($product['name']) . '</strong> to your cart.');
    header('Location: ' . BASE_URL . '/user/cart.php');
    exit;
}

// Related Eco Products in same category
$relStmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 3");
$relStmt->execute([$product['category_id'], $id]);
$related = $relStmt->fetchAll();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo sanitize($product['name']); ?> — EcoNest</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="site-nav">
    <div class="container nav-inner">
      <a href="<?php echo BASE_URL; ?>/user/index.php" class="brand-link">
        <svg width="26" height="26" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="brand-text font-playfair italic">EcoNest</span>
      </a>

      <ul class="nav-links">
        <li><a href="<?php echo BASE_URL; ?>/user/index.php" class="nav-pill-item">Home</a></li>
        <li><a href="<?php echo BASE_URL; ?>/user/index.php#categories" class="nav-pill-item">Categories</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/login.php" class="nav-pill-item">Admin</a></li>
      </ul>

      <div class="nav-actions">
        <a href="<?php echo BASE_URL; ?>/user/cart.php" class="cart-button" title="View Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17 18a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2M1 2h3.27l.94 2H20a1 1 0 0 1 1 1c0 .17-.05.34-.12.5l-3.58 6.47c-.34.61-1 1.03-1.75 1.03H8.53l-.13.27L8.27 14h11.73v2H8.53c-1.39 0-2.31-.96-2.67-1.89L3.6 4H1V2m6 16a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2m8.5-10l2.78-5H6.14l2.36 5h7Z"/>
          </svg>
          <span class="cart-badge"><?php echo getCartCount(); ?></span>
        </a>
      </div>
    </div>
  </nav>

  <div class="container" style="padding-top: 3rem; padding-bottom: 5rem;">
    
    <?php if ($flash): ?>
      <div class="alert alert-<?php echo $flash['type']; ?>">
        <?php echo $flash['text']; ?>
      </div>
    <?php endif; ?>

    <!-- Breadcrumb -->
    <div style="margin-bottom: 2rem; font-size: 0.88rem; color: var(--text-muted);">
      <a href="<?php echo BASE_URL; ?>/user/index.php" style="color: var(--text-muted); text-decoration: none;">Home</a> &gt; 
      <span style="color: #10b981;"><?php echo sanitize($product['category_name']); ?></span> &gt; 
      <span style="color: #ffffff;"><?php echo sanitize($product['name']); ?></span>
    </div>

    <!-- Product Layout Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3.5rem; align-items: start; background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 2.5rem; box-shadow: var(--shadow-card);">
      
      <!-- Left: Image -->
      <div style="background: #0d0f17; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-color);">
        <img src="<?php echo sanitize($product['image_url']); ?>" alt="<?php echo sanitize($product['name']); ?>" style="width: 100%; max-height: 480px; object-fit: cover;">
      </div>

      <!-- Right: Details -->
      <div>
        <span class="product-category-tag" style="color: #10b981;">🌿 <?php echo sanitize($product['category_name']); ?></span>
        <h1 class="font-playfair italic" style="font-size: 2.3rem; color: #ffffff; margin: 0.4rem 0 1rem; line-height: 1.2;">
          <?php echo sanitize($product['name']); ?>
        </h1>

        <div style="font-size: 2.2rem; font-weight: 800; color: #10b981; margin-bottom: 1.5rem;">
          <?php echo formatPrice($product['price']); ?>
        </div>

        <div style="margin-bottom: 1.5rem;">
          <span style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; font-weight: 700;">Material Composition:</span><br>
          <strong style="color: #ffffff; font-size: 1rem;">🌱 <?php echo sanitize($product['material']); ?></strong>
        </div>

        <p style="color: rgba(255, 255, 255, 0.85); font-size: 0.98rem; line-height: 1.7; margin-bottom: 2rem;">
          <?php echo nl2br(sanitize($product['description'])); ?>
        </p>

        <!-- Eco Impact Box -->
        <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--radius-sm); padding: 1.25rem; margin-bottom: 2rem; font-size: 0.9rem;">
          <div>📦 <strong>Stock Status:</strong> 
            <?php if ($product['stock_quantity'] > 0): ?>
              <span style="color: var(--success); font-weight: 700;">In Stock (<?php echo $product['stock_quantity']; ?> units available)</span>
            <?php else: ?>
              <span style="color: var(--danger); font-weight: 700;">Sold Out</span>
            <?php endif; ?>
          </div>
          <div style="margin-top: 0.4rem; color: #34d399;">🌍 <strong>Zero Waste Impact:</strong> 100% Plastic-Free & Biodegradable Certified</div>
        </div>

        <!-- Add to Cart Form -->
        <?php if ($product['stock_quantity'] > 0): ?>
          <form method="POST" action="">
            <input type="hidden" name="add_to_cart" value="1">
            <div style="display: flex; gap: 1rem; align-items: center;">
              <div style="width: 100px;">
                <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" required>
              </div>
              <button type="submit" class="btn btn-primary" style="flex: 1; padding: 0.85rem 1.5rem; background: #10b981;">
                Add to Cart &rarr;
              </button>
            </div>
          </form>
        <?php else: ?>
          <button class="btn btn-secondary" disabled style="width: 100%;">Currently Out of Stock</button>
        <?php endif; ?>
      </div>

    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
      <div style="margin-top: 4rem;">
        <h3 class="font-playfair italic" style="font-size: 1.75rem; color: #ffffff; margin-bottom: 1.5rem;">Similar Sustainable Alternatives</h3>
        <div class="products-grid">
          <?php foreach ($related as $rel): ?>
            <div class="product-card">
              <div class="product-image-box">
                <img src="<?php echo sanitize($rel['image_url']); ?>" alt="<?php echo sanitize($rel['name']); ?>">
              </div>
              <div class="product-body">
                <h4 class="product-title">
                  <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $rel['id']; ?>">
                    <?php echo sanitize($rel['name']); ?>
                  </a>
                </h4>
                <div class="product-foot">
                  <span class="product-price-val"><?php echo formatPrice($rel['price']); ?></span>
                  <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $rel['id']; ?>" class="btn btn-primary btn-sm" style="background: #10b981;">View</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>

  <footer class="site-footer">
    <div class="container">
      <p style="color: var(--text-muted); font-size: 0.85rem;">
        &copy; <?php echo date('Y'); ?> EcoNest. Sustainable Living Store.
      </p>
    </div>
  </footer>

  <script src="<?php echo BASE_URL; ?>/js/script.js"></script>
</body>
</html>
