<?php
/**
 * 5. 🛍️ User / Client Shopping Section — Checkout
 * File: user/checkout.php
 */
require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$cartItems = $_SESSION['cart'] ?? [];
if (empty($cartItems)) {
    header('Location: ' . BASE_URL . '/user/cart.php');
    exit;
}

// Server-side recalculation of totals based on trusted DB prices
$subtotal = 0;
$validatedCart = [];

foreach ($cartItems as $itemId => $item) {
    $stmt = $pdo->prepare("SELECT id, name, price, stock_quantity FROM products WHERE id = ?");
    $stmt->execute([(int)$itemId]);
    $prod = $stmt->fetch();
    
    if ($prod) {
        $qty = max(1, (int)$item['quantity']);
        $itemTotal = (float)$prod['price'] * $qty;
        $subtotal += $itemTotal;
        $validatedCart[] = [
            'id' => $prod['id'],
            'name' => $prod['name'],
            'price' => (float)$prod['price'],
            'quantity' => $qty,
            'subtotal' => $itemTotal,
            'stock' => (int)$prod['stock_quantity']
        ];
    }
}

$shipping = $subtotal >= 499 ? 0 : 49.00;
$grandTotal = $subtotal + $shipping;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $shippingAddress = trim($_POST['shipping_address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? 'Cash on Delivery');

    // Server-Side Validation
    if (empty($customerName)) $errors[] = 'Full name is required.';
    if (empty($customerEmail) || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email address is required.';
    if (empty($customerPhone) || strlen($customerPhone) < 7) $errors[] = 'Valid phone number is required.';
    if (empty($shippingAddress)) $errors[] = 'Street address is required.';
    if (empty($city)) $errors[] = 'City is required.';
    if (empty($state)) $errors[] = 'State/Province is required.';
    if (empty($postalCode)) $errors[] = 'Pincode / Postal code is required.';

    // Validate Stock Availability
    foreach ($validatedCart as $vItem) {
        if ($vItem['quantity'] > $vItem['stock']) {
            $errors[] = 'Sorry, only ' . $vItem['stock'] . ' units of "' . sanitize($vItem['name']) . '" are currently in stock.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $orderCode = 'ECO-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

            $stmt = $pdo->prepare("
                INSERT INTO orders (order_code, customer_name, customer_email, customer_phone, shipping_address, city, state, postal_code, total_amount, payment_method, order_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
            ");
            $stmt->execute([
                $orderCode, $customerName, $customerEmail, $customerPhone, $shippingAddress, $city, $state, $postalCode, $grandTotal, $paymentMethod
            ]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stockStmt = $pdo->prepare("
                UPDATE products SET stock_quantity = GREATEST(0, stock_quantity - ?) WHERE id = ?
            ");

            foreach ($validatedCart as $vItem) {
                $itemStmt->execute([
                    $orderId, $vItem['id'], $vItem['name'], $vItem['price'], $vItem['quantity'], $vItem['subtotal']
                ]);
                $stockStmt->execute([$vItem['quantity'], $vItem['id']]);
            }

            $pdo->commit();

            // Clear Cart Session
            $_SESSION['cart'] = [];

            header('Location: ' . BASE_URL . '/user/order-success.php?code=' . urlencode($orderCode));
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Order processing error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout — EcoNest</title>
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
        <li><a href="<?php echo BASE_URL; ?>/user/index.php#catalog" class="nav-pill-item">Shop</a></li>
        <li><a href="<?php echo BASE_URL; ?>/user/cart.php" class="nav-pill-item">Cart</a></li>
      </ul>
    </div>
  </nav>

  <div class="container" style="padding-top: 3.5rem; padding-bottom: 5rem;">
    
    <h1 class="font-playfair italic" style="font-size: 2.4rem; color: #ffffff; margin-bottom: 1.5rem;">Shipping & Checkout</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul style="margin-left: 1.25rem;">
          <?php foreach ($errors as $err): ?>
            <li><?php echo sanitize($err); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2.5rem; align-items: start;">
      
      <!-- Shipping Details Form -->
      <div style="background: var(--dark-card); padding: 2.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-card);">
        <h3 class="font-playfair italic" style="font-size: 1.35rem; color: #ffffff; margin-bottom: 1.5rem;">Customer Delivery Information</h3>

        <div class="form-group">
          <label class="form-label">Full Name *</label>
          <input type="text" name="customer_name" class="form-control" required placeholder="e.g. Rahul Sharma" value="<?php echo sanitize($_POST['customer_name'] ?? ''); ?>">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" name="customer_email" class="form-control" required placeholder="rahul@example.com" value="<?php echo sanitize($_POST['customer_email'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number *</label>
            <input type="tel" name="customer_phone" class="form-control" required placeholder="+91 98765 43210" value="<?php echo sanitize($_POST['customer_phone'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Street Address *</label>
          <textarea name="shipping_address" class="form-control" rows="3" required placeholder="Flat/House No, Apartment, Street name"><?php echo sanitize($_POST['shipping_address'] ?? ''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">City *</label>
            <input type="text" name="city" class="form-control" required placeholder="Bengaluru" value="<?php echo sanitize($_POST['city'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label">State *</label>
            <input type="text" name="state" class="form-control" required placeholder="Karnataka" value="<?php echo sanitize($_POST['state'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Pincode *</label>
            <input type="text" name="postal_code" class="form-control" required placeholder="560001" value="<?php echo sanitize($_POST['postal_code'] ?? ''); ?>">
          </div>
        </div>

        <h3 class="font-playfair italic" style="font-size: 1.35rem; color: #ffffff; margin: 2rem 0 1rem;">Payment Method</h3>
        <label style="display: flex; align-items: center; gap: 0.75rem; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: var(--radius-sm); padding: 1.1rem; cursor: pointer;">
          <input type="radio" name="payment_method" value="Cash on Delivery" checked>
          <span><strong style="color: #10b981;">Cash on Delivery / UPI on Delivery</strong> (Zero Advance Fee, Plastic-Free Packaging)</span>
        </label>
      </div>

      <!-- Order Review & Summary -->
      <div style="background: var(--dark-card); padding: 2.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-card);">
        <h3 class="font-playfair italic" style="font-size: 1.35rem; color: #ffffff; margin-bottom: 1.5rem;">Order Summary</h3>

        <div style="max-height: 260px; overflow-y: auto; margin-bottom: 1.5rem; padding-right: 0.5rem;">
          <?php foreach ($validatedCart as $item): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.9rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 0.6rem;">
              <div>
                <strong style="color: #ffffff;"><?php echo sanitize($item['name']); ?></strong><br>
                <span style="color: var(--text-muted); font-size: 0.82rem;"><?php echo $item['quantity']; ?> &times; <?php echo formatPrice($item['price']); ?></span>
              </div>
              <span style="font-weight: 700; color: #ffffff;"><?php echo formatPrice($item['subtotal']); ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; margin-bottom: 0.6rem; color: var(--text-muted);">
          <span>Subtotal</span>
          <strong style="color: #ffffff;"><?php echo formatPrice($subtotal); ?></strong>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-muted);">
          <span>Carbon-Neutral Shipping</span>
          <span><?php echo $shipping == 0 ? '<strong style="color: var(--success);">FREE</strong>' : formatPrice($shipping); ?></span>
        </div>

        <div style="border-top: 2px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; font-size: 1.4rem; font-weight: 800; color: #ffffff;">
          <span>Total</span>
          <span style="color: #10b981;"><?php echo formatPrice($grandTotal); ?></span>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.75rem; padding: 0.95rem; font-size: 1rem; background: #10b981;">
          Confirm Order &rarr;
        </button>
      </div>

    </form>

  </div>

  <footer class="site-footer">
    <div class="container">
      <p style="color: var(--text-muted); font-size: 0.85rem;">
        &copy; <?php echo date('Y'); ?> EcoNest. Transactional Security & Inventory Synchronization.
      </p>
    </div>
  </footer>

  <script src="<?php echo BASE_URL; ?>/js/script.js"></script>
</body>
</html>
