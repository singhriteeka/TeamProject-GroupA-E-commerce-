<?php
/**
 * 5. 🛍️ User / Client Shopping Section — Shopping Cart
 * File: user/cart.php
 */
require_once __DIR__ . '/../config/database.php';

// Handle Cart Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 1);
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
            setFlashMessage('info', 'Cart updated successfully.');
        }
    } elseif ($action === 'remove') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            setFlashMessage('info', 'Item removed from your cart.');
        }
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        setFlashMessage('info', 'Your cart has been cleared.');
    }
    
    header('Location: ' . BASE_URL . '/user/cart.php');
    exit;
}

$cartItems = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += ($item['price'] * $item['quantity']);
}
$shipping = ($subtotal >= 499 || $subtotal == 0) ? 0 : 49.00;
$grandTotal = $subtotal > 0 ? ($subtotal + $shipping) : 0;

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart — EcoNest</title>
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
        <li><a href="<?php echo BASE_URL; ?>/admin/login.php" class="nav-pill-item">Admin</a></li>
      </ul>

      <div class="nav-actions">
        <a href="<?php echo BASE_URL; ?>/user/cart.php" class="cart-button active" title="View Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17 18a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2M1 2h3.27l.94 2H20a1 1 0 0 1 1 1c0 .17-.05.34-.12.5l-3.58 6.47c-.34.61-1 1.03-1.75 1.03H8.53l-.13.27L8.27 14h11.73v2H8.53c-1.39 0-2.31-.96-2.67-1.89L3.6 4H1V2m6 16a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2m8.5-10l2.78-5H6.14l2.36 5h7Z"/>
          </svg>
          <span class="cart-badge"><?php echo getCartCount(); ?></span>
        </a>
      </div>
    </div>
  </nav>

  <div class="container" style="padding-top: 3.5rem; padding-bottom: 5rem;">
    
    <h1 class="font-playfair italic" style="font-size: 2.4rem; color: #ffffff; margin-bottom: 1.5rem;">Shopping Cart</h1>

    <?php if ($flash): ?>
      <div class="alert alert-<?php echo $flash['type']; ?>">
        <?php echo $flash['text']; ?>
      </div>
    <?php endif; ?>

    <?php if (empty($cartItems)): ?>
      <div style="text-align: center; padding: 5rem 2rem; background: var(--dark-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="var(--text-muted)" style="margin: 0 auto 1.5rem; opacity: 0.5;">
          <path d="M17 18a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2M1 2h3.27l.94 2H20a1 1 0 0 1 1 1c0 .17-.05.34-.12.5l-3.58 6.47c-.34.61-1 1.03-1.75 1.03H8.53l-.13.27L8.27 14h11.73v2H8.53c-1.39 0-2.31-.96-2.67-1.89L3.6 4H1V2m6 16a2 2 0 0 1 2 2 2 2 0 0 1-2 2 2 2 0 0 1-2-2c0-1.11.89-2 2-2m8.5-10l2.78-5H6.14l2.36 5h7Z"/>
        </svg>
        <h2 class="font-playfair italic" style="font-size: 1.8rem; margin-bottom: 0.5rem; color: #ffffff;">Your Cart is Empty</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Explore our curated sustainable products and start making a greener choice.</p>
        <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" class="btn btn-primary" style="background: #10b981;">Browse Eco Products &rarr;</a>
      </div>
    <?php else: ?>
      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2.5rem; align-items: start;">
        
        <!-- Cart Items Table -->
        <div class="table-container">
          <table class="custom-table">
            <thead>
              <tr>
                <th>Sustainable Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cartItems as $item): ?>
                <?php $itemTotal = $item['price'] * $item['quantity']; ?>
                <tr>
                  <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                      <img src="<?php echo sanitize($item['image_url']); ?>" alt="" style="width: 54px; height: 54px; border-radius: var(--radius-sm); object-fit: cover;">
                      <div>
                        <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $item['id']; ?>" style="color: #ffffff; font-weight: 600; text-decoration: none;">
                          <?php echo sanitize($item['name']); ?>
                        </a>
                      </div>
                    </div>
                  </td>
                  <td><?php echo formatPrice($item['price']); ?></td>
                  <td>
                    <form method="POST" action="" style="display: inline-block;">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                      <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="form-control" style="width: 70px; padding: 0.35rem 0.5rem;" onchange="this.form.submit()">
                    </form>
                  </td>
                  <td style="font-weight: 700; color: #ffffff;"><?php echo formatPrice($itemTotal); ?></td>
                  <td>
                    <form method="POST" action="">
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                      <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.25rem 0.6rem;">&times;</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Order Summary Card -->
        <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; box-shadow: var(--shadow-card);">
          <h3 class="font-playfair italic" style="font-size: 1.4rem; color: #ffffff; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
            Order Summary
          </h3>

          <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.95rem; color: var(--text-muted);">
            <span>Subtotal</span>
            <strong style="color: #ffffff;"><?php echo formatPrice($subtotal); ?></strong>
          </div>

          <div style="display: flex; justify-content: space-between; margin-bottom: 1.25rem; font-size: 0.95rem; color: var(--text-muted);">
            <span>Carbon-Neutral Shipping</span>
            <span><?php echo $shipping == 0 ? '<strong style="color: var(--success);">FREE</strong>' : formatPrice($shipping); ?></span>
          </div>

          <?php if ($shipping > 0): ?>
            <p style="font-size: 0.8rem; color: #10b981; margin-bottom: 1.25rem;">
              Add <?php echo formatPrice(499 - $subtotal); ?> more for Free Carbon-Neutral Shipping!
            </p>
          <?php endif; ?>

          <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; font-size: 1.35rem; font-weight: 800; color: #ffffff;">
            <span>Total</span>
            <span style="color: #10b981;"><?php echo formatPrice($grandTotal); ?></span>
          </div>

          <a href="<?php echo BASE_URL; ?>/user/checkout.php" class="btn btn-primary" style="width: 100%; margin-top: 1.75rem; padding: 0.9rem; background: #10b981;">
            Proceed to Checkout &rarr;
          </a>

          <div style="margin-top: 1.25rem; text-align: center;">
            <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" style="color: var(--text-muted); font-size: 0.85rem; text-decoration: none;">&larr; Continue Exploring</a>
          </div>
        </div>

      </div>
    <?php endif; ?>

  </div>

  <footer class="site-footer">
    <div class="container">
      <p style="color: var(--text-muted); font-size: 0.85rem;">
        &copy; <?php echo date('Y'); ?> EcoNest. Session-based Cart Management.
      </p>
    </div>
  </footer>

  <script src="<?php echo BASE_URL; ?>/js/script.js"></script>
</body>
</html>
