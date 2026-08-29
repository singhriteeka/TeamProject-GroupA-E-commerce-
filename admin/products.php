<?php
/**
 * 4. 👨‍💼 Admin Management Section — Products List
 * File: admin/products.php
 */
require_once __DIR__ . '/../config/database.php';
checkAdminAuth();

$pdo = getDBConnection();
$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['category'] ?? 0);

$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($category > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.material LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

$sql .= " ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products Inventory — EcoNest Admin</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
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
        <li><a href="<?php echo BASE_URL; ?>/admin/products.php" class="active">📦 Eco Products</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/add-product.php">➕ Add Product</a></li>
        <li><a href="<?php echo BASE_URL; ?>/user/index.php" target="_blank">🌐 Live Storefront</a></li>
        <li style="margin-top: auto;"><a href="<?php echo BASE_URL; ?>/admin/logout.php" style="color: #f87171;">🚪 Logout</a></li>
      </ul>
    </aside>

    <main class="admin-content">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <div>
          <h1 class="font-playfair italic" style="font-size: 2rem; color: #ffffff;">Sustainable Product Catalog</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Manage inventory strictly under the 6 approved EcoNest departments</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/add-product.php" class="btn btn-primary" style="background: #10b981;">➕ Add New Eco Product</a>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
          <?php echo $flash['text']; ?>
        </div>
      <?php endif; ?>

      <!-- Filter Controls -->
      <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 2rem;">
        <form method="GET" action="" style="display: flex; gap: 1rem; flex-wrap: wrap;">
          <input type="text" name="search" class="form-control" placeholder="Search eco products..." value="<?php echo sanitize($search); ?>" style="flex: 1; min-width: 200px;">
          <select name="category" class="form-control" style="width: 220px;" onchange="this.form.submit()">
            <option value="0">All Departments (6)</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>>
                <?php echo sanitize($cat['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary btn-sm" style="background: #10b981;">Filter</button>
          <?php if (!empty($search) || $category > 0): ?>
            <a href="<?php echo BASE_URL; ?>/admin/products.php" class="btn btn-secondary btn-sm">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <!-- Products Inventory Table -->
      <div class="table-container">
        <table class="custom-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Thumbnail</th>
              <th>Product Name</th>
              <th>Department</th>
              <th>Material</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($products)): ?>
              <tr>
                <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 3rem;">No products found matching your filter criteria.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td>#<?php echo $p['id']; ?></td>
                  <td>
                    <img src="<?php echo sanitize($p['image_url']); ?>" alt="" style="width: 48px; height: 48px; border-radius: var(--radius-sm); object-fit: cover;">
                  </td>
                  <td>
                    <strong style="color: #ffffff;"><?php echo sanitize($p['name']); ?></strong>
                    <?php if ($p['featured']): ?>
                      <span style="display: inline-block; background: rgba(16, 185, 129, 0.2); color: #34d399; font-size: 0.68rem; padding: 0.15rem 0.4rem; border-radius: var(--radius-full); margin-left: 0.4rem;">Featured</span>
                    <?php endif; ?>
                  </td>
                  <td style="color: #10b981; font-weight: 500;"><?php echo sanitize($p['category_name']); ?></td>
                  <td style="color: var(--text-muted); font-size: 0.85rem;"><?php echo sanitize($p['material'] ?? 'Eco Material'); ?></td>
                  <td style="font-weight: 700; color: #ffffff;"><?php echo formatPrice($p['price']); ?></td>
                  <td>
                    <span style="font-weight: 700; color: <?php echo $p['stock_quantity'] < 10 ? 'var(--danger)' : 'var(--success)'; ?>;">
                      <?php echo $p['stock_quantity']; ?> units
                    </span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 0.5rem;">
                      <a href="<?php echo BASE_URL; ?>/admin/edit-product.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                      <a href="<?php echo BASE_URL; ?>/admin/delete-product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this sustainable product?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </main>
  </div>
</body>
</html>
