<?php
require_once __DIR__ . '/../database.php';
checkAdminAuth();

$pdo = getDBConnection();

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();
$lowStockCount = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity < 10")->fetchColumn();

$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5")->fetchAll();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — EcoNest</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style.css">
</head>
<body>
  <div class="admin-shell">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.5rem 1.5rem; border-bottom: 1px solid var(--border-color);">
        <svg width="24" height="24" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="font-playfair italic" style="font-size: 1.4rem; color: #ffffff;">EcoNest Admin</span>
      </div>

      <ul class="admin-nav-list">
        <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="active">📊 Dashboard</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/product.php">📦 Eco Products</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admin/add-product.php">➕ Add Product</a></li>
        <li><a href="<?php echo BASE_URL; ?>/index.php" target="_blank">🌐 Live Storefront</a></li>
        <li style="margin-top: auto;"><a href="<?php echo BASE_URL; ?>/admin/logout.php" style="color: #f87171;">🚪 Logout</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-content">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <div>
          <h1 class="font-playfair italic" style="font-size: 2rem; color: #ffffff;">Eco Operations Dashboard</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Administrator: <?php echo sanitize($_SESSION['admin_name'] ?? 'EcoNest Admin'); ?></p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/add-product.php" class="btn btn-primary btn-sm" style="background: #10b981;">➕ Add Eco Product</a>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
          <?php echo $flash['text']; ?>
        </div>
      <?php endif; ?>

      <!-- Stat Cards -->
      <div class="stats-grid">
        <div class="stat-box">
          <div class="stat-title">Sustainable Products</div>
          <div class="stat-num"><?php echo $totalProducts; ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-title">Customer Orders</div>
          <div class="stat-num"><?php echo $totalOrders; ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-title">Total Sales Revenue</div>
          <div class="stat-num" style="color: #10b981;"><?php echo formatPrice($totalRevenue); ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-title">Low Stock Alert (&lt; 10)</div>
          <div class="stat-num" style="color: <?php echo $lowStockCount > 0 ? 'var(--danger)' : 'var(--success)'; ?>;">
            <?php echo $lowStockCount; ?>
          </div>
        </div>
      </div>

      <!-- Recent Orders Table -->
      <div>
        <h2 class="font-playfair italic" style="font-size: 1.5rem; color: #ffffff; margin-bottom: 1.25rem;">Recent Customer Orders</h2>
        <div class="table-container">
          <table class="custom-table">
            <thead>
              <tr>
                <th>Order Code</th>
                <th>Customer</th>
                <th>City</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($recentOrders)): ?>
                <tr>
                  <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 3rem;">No customer orders placed yet.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($recentOrders as $ord): ?>
                  <tr>
                    <td><strong style="color: #10b981;">#<?php echo sanitize($ord['order_code']); ?></strong></td>
                    <td><?php echo sanitize($ord['customer_name']); ?></td>
                    <td><?php echo sanitize($ord['city']); ?></td>
                    <td style="font-weight: 700; color: #ffffff;"><?php echo formatPrice($ord['total_amount']); ?></td>
                    <td><span style="background: rgba(16, 185, 129, 0.15); color: #34d399; padding: 0.25rem 0.65rem; border-radius: var(--radius-full); font-size: 0.75rem; font-weight: 700;"><?php echo sanitize($ord['order_status']); ?></span></td>
                    <td style="color: var(--text-muted);"><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>

  <script src="<?php echo BASE_URL; ?>/script.js"></script>
</body>
</html>
