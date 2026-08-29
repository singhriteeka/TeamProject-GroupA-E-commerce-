<?php
require_once __DIR__ . '/../database.php';
checkAdminAuth();

$pdo = getDBConnection();
$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: ' . BASE_URL . '/admin/product.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    die('Product not found. <a href="' . BASE_URL . '/admin/product.php">Return</a>');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $shortDesc = trim($_POST['short_description'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $material = trim($_POST['material'] ?? 'Natural Sustainable Material');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock_quantity'] ?? 0);
    $imageUrl = trim($_POST['image_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;

    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));

    if (empty($name)) $errors[] = 'Product name is required.';
    if ($categoryId <= 0) $errors[] = 'Please select a valid EcoNest category.';
    if ($price <= 0) $errors[] = 'Price must be greater than zero.';
    if (empty($imageUrl)) $errors[] = 'Product image URL is required.';

    if (empty($errors)) {
        try {
            $stmtUpdate = $pdo->prepare("
                UPDATE products 
                SET category_id = ?, name = ?, slug = ?, short_description = ?, description = ?, material = ?, price = ?, stock_quantity = ?, image_url = ?, featured = ?
                WHERE id = ?
            ");
            $stmtUpdate->execute([$categoryId, $name, $slug, $shortDesc, $desc, $material, $price, $stock, $imageUrl, $featured, $productId]);

            setFlashMessage('success', 'Product <strong>' . sanitize($name) . '</strong> updated successfully.');
            header('Location: ' . BASE_URL . '/admin/product.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database update error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Eco Product — EcoNest Admin</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style.css">
</head>
<body>
  <div class="admin-shell">
    
    <aside class="admin-sidebar">
      <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.5rem 1.5rem; border-bottom: 1px solid var(--border-color);">
        <svg width="24" height="24" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="font-playfair italic" style="font-size: 1.4rem; color: #ffffff;">EcoNest Admin</span>
      </div>

      <ul class="admin-nav-list">
        <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">📊 Dashboard</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/product.php">📦 Eco Products</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/add-product.php">➕ Add Product</a></li>
        <li><a href="<?php echo BASE_URL; ?>/index.php" target="_blank">🌐 Live Storefront</a></li>
        <li style="margin-top: auto;"><a href="<?php echo BASE_URL; ?>/admin/logout.php" style="color: #f87171;">🚪 Logout</a></li>
      </ul>
    </aside>

    <main class="admin-content">
      <div style="margin-bottom: 2.5rem;">
        <h1 class="font-playfair italic" style="font-size: 2rem; color: #ffffff;">Edit Eco Product</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Editing <?php echo sanitize($product['name']); ?></p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul style="margin-left: 1.25rem;">
            <?php foreach ($errors as $err): ?>
              <li><?php echo sanitize($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div style="background: var(--dark-card); padding: 2.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); max-width: 800px; box-shadow: var(--shadow-card);">
        <form method="POST" action="">
          <div class="form-group">
            <label class="form-label">Product Name *</label>
            <input type="text" name="name" class="form-control" required value="<?php echo sanitize($_POST['name'] ?? $product['name']); ?>">
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label">Approved Category *</label>
              <select name="category_id" class="form-control" required>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>" <?php echo ((isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) || $product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo sanitize($cat['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Price ($ USD) *</label>
              <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo sanitize($_POST['price'] ?? $product['price']); ?>">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label">Material Composition</label>
              <input type="text" name="material" class="form-control" value="<?php echo sanitize($_POST['material'] ?? ($product['material'] ?? 'Natural Sustainable Material')); ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Stock Quantity *</label>
              <input type="number" name="stock_quantity" class="form-control" required value="<?php echo sanitize($_POST['stock_quantity'] ?? $product['stock_quantity']); ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Featured Product?</label>
            <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer;">
              <input type="checkbox" name="featured" value="1" <?php echo ((isset($_POST['featured']) && $_POST['featured'] == '1') || (!empty($product['featured']))) ? 'checked' : ''; ?>>
              <span style="color: #ffffff; font-size: 0.9rem;">Highlight on Homepage Featured Section</span>
            </label>
          </div>

          <div class="form-group">
            <label class="form-label">Image URL *</label>
            <input type="url" name="image_url" class="form-control" required value="<?php echo sanitize($_POST['image_url'] ?? $product['image_url']); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Short Summary</label>
            <input type="text" name="short_description" class="form-control" value="<?php echo sanitize($_POST['short_description'] ?? $product['short_description']); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Full Description</label>
            <textarea name="description" rows="4" class="form-control"><?php echo sanitize($_POST['description'] ?? $product['description']); ?></textarea>
          </div>

          <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1; background: #10b981;">Update Eco Product</button>
            <a href="<?php echo BASE_URL; ?>/admin/product.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>

    </main>
  </div>
</body>
</html>
