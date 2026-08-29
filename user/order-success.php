<?php
/**
 * 5. 🛍️ User / Client Shopping Section — Order Confirmation
 * File: user/order-success.php
 */
require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$code = trim($_GET['code'] ?? '');
if (empty($code)) {
    header('Location: ' . BASE_URL . '/user/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_code = ?");
$stmt->execute([$code]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: ' . BASE_URL . '/user/index.php');
    exit;
}

$itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemStmt->execute([$order['id']]);
$items = $itemStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed — EcoNest</title>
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
    </div>
  </nav>

  <div class="container" style="max-width: 800px; padding-top: 4rem; padding-bottom: 5rem;">
    
    <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 3rem; text-align: center; box-shadow: var(--shadow-card);">
      
      <!-- Success Icon -->
      <div style="width: 72px; height: 72px; background: rgba(16, 185, 129, 0.15); color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; border: 1px solid rgba(16, 185, 129, 0.3);">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M20 6L9 17l-5-5"/>
        </svg>
      </div>

      <h1 class="font-playfair italic" style="font-size: 2.4rem; color: #ffffff; margin-bottom: 0.5rem;">
        🌱 Your greener choice is on its way!
      </h1>
      <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 2rem;">
        Thank you for choosing conscious living. Your order reference is <strong style="color: #10b981;">#<?php echo sanitize($order['order_code']); ?></strong>.
      </p>

      <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem; text-align: left; margin-bottom: 2.5rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
          <div>
            <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Customer Details</span><br>
            <strong style="color: #ffffff;"><?php echo sanitize($order['customer_name']); ?></strong><br>
            <span style="color: var(--text-muted);"><?php echo sanitize($order['customer_email']); ?></span><br>
            <span style="color: var(--text-muted);"><?php echo sanitize($order['customer_phone']); ?></span>
          </div>
          <div>
            <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Shipping Address</span><br>
            <span style="color: #ffffff;"><?php echo sanitize($order['shipping_address']); ?><br><?php echo sanitize($order['city']); ?>, <?php echo sanitize($order['state'] ?? 'State'); ?> - <?php echo sanitize($order['postal_code']); ?></span>
          </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; border-top: 1px solid var(--border-color);">
          <thead>
            <tr style="text-align: left; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">
              <th style="padding: 0.85rem 0;">Eco Item</th>
              <th style="padding: 0.85rem 0; text-align: center;">Qty</th>
              <th style="padding: 0.85rem 0; text-align: right;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr style="border-top: 1px solid rgba(255, 255, 255, 0.05); font-size: 0.92rem;">
                <td style="padding: 0.85rem 0; color: #ffffff;"><?php echo sanitize($it['product_name']); ?></td>
                <td style="padding: 0.85rem 0; text-align: center; color: var(--text-muted);"><?php echo $it['quantity']; ?></td>
                <td style="padding: 0.85rem 0; text-align: right; font-weight: 700; color: #ffffff;"><?php echo formatPrice($it['subtotal']); ?></td>
              </tr>
            <?php endforeach; ?>
            <tr style="border-top: 2px solid var(--border-color); font-size: 1.25rem; font-weight: 800;">
              <td colspan="2" style="padding: 1rem 0; color: #ffffff;">Total Amount Paid / Due:</td>
              <td style="padding: 1rem 0; text-align: right; color: #10b981;"><?php echo formatPrice($order['total_amount']); ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="<?php echo BASE_URL; ?>/user/index.php" class="btn btn-primary" style="background: #10b981;">
          Continue Shopping &rarr;
        </a>
        <button onclick="window.print()" class="btn btn-secondary">
          Print Receipt 🖨️
        </button>
      </div>

    </div>

  </div>

  <footer class="site-footer">
    <div class="container">
      <p style="color: var(--text-muted); font-size: 0.85rem;">
        &copy; <?php echo date('Y'); ?> EcoNest. Sustainable Living Project.
      </p>
    </div>
  </footer>

  <script src="<?php echo BASE_URL; ?>/js/script.js"></script>
</body>
</html>
