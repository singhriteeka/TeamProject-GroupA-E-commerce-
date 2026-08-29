<?php
/**
 * 5. 🛍️ User / Client Shopping Section — Main Homepage
 * File: user/index.php
 * URL: http://localhost/ecommerce/user/index.php
 */
require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

// Fetch 6 Approved Eco Categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// Category Filter & Search
$selectedCat = (int)($_GET['category'] ?? 0);
$search = trim($_GET['search'] ?? '');
$sort = trim($_GET['sort'] ?? 'featured');

$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($selectedCat > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $selectedCat;
}

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.material LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($sort === 'price_asc') {
    $sql .= " ORDER BY p.price ASC";
} elseif ($sort === 'price_desc') {
    $sql .= " ORDER BY p.price DESC";
} else {
    $sql .= " ORDER BY p.featured DESC, p.id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch Popular Everyday Swaps Under ₹299
$budgetProducts = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.price <= 299.00 ORDER BY p.id ASC LIMIT 4")->fetchAll();

$bgImage1 = "https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260609_195923_b0ba8ace-1d1d-4f2c-9a28-1ab84b330680.png&w=1280&q=85";
$bgImage2 = "https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260609_201152_bba90a12-bf12-459f-91f0-51f237dbaf3b.png&w=1280&q=85";

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EcoNest — Small Choices. A Greener Everyday.</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>

  <!-- Premium Sticky Navbar -->
  <nav class="site-nav">
    <div class="container nav-inner">
      <a href="<?php echo BASE_URL; ?>/user/index.php" class="brand-link">
        <svg width="26" height="26" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="brand-text font-playfair italic">EcoNest</span>
      </a>

      <ul class="nav-links">
        <li><a href="<?php echo BASE_URL; ?>/user/index.php" class="nav-pill-item active">Home</a></li>
        <li><a href="#catalog" class="nav-pill-item">Shop</a></li>
        <li><a href="#categories" class="nav-pill-item">Categories</a></li>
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

  <!-- 3D Cursor Spotlight Hero Section -->
  <section class="hero-section">
    <div class="base-image-layer hero-zoom" style="background-image: url('<?php echo $bgImage1; ?>');"></div>
    <div class="reveal-image-layer" style="background-image: url('<?php echo $bgImage2; ?>');"></div>

    <div class="cursor-hint">
      <span>Move cursor to reveal sustainable living layers</span>
    </div>

    <div class="hero-heading-wrap">
      <h1 class="hero-main-title">
        <span class="hero-line-1 font-playfair italic hero-anim hero-reveal" style="animation-delay: 0.25s;">
          Small Choices.
        </span>
        <span class="hero-line-2 hero-anim hero-reveal" style="animation-delay: 0.42s; color: #10b981;">
          A Greener Everyday.
        </span>
      </h1>
    </div>

    <div class="hero-bottom-left hero-anim hero-fade" style="animation-delay: 0.7s;">
      <p>
        Discover thoughtfully designed products that make everyday living more reusable, responsible and sustainable.
      </p>
    </div>

    <div class="hero-bottom-right hero-anim hero-fade" style="animation-delay: 0.85s;">
      <p>
        100% plastic-free, reusable essentials replacing single-use waste in modern homes.
      </p>
      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="#catalog" class="btn btn-primary" style="background: #10b981;">
          <span>Shop Sustainable</span> &rarr;
        </a>
        <a href="#categories" class="btn btn-secondary">
          <span>Explore Categories</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Main Container -->
  <div class="container" style="padding-top: 4.5rem; padding-bottom: 5rem;">
    
    <?php if ($flash): ?>
      <div class="alert alert-<?php echo $flash['type']; ?>">
        <?php echo $flash['text']; ?>
      </div>
    <?php endif; ?>

    <!-- 1. Shop by Category (6 Approved Eco Categories) -->
    <section id="categories" style="margin-bottom: 5rem;">
      <div style="text-align: center; max-width: 680px; margin: 0 auto 3rem;">
        <span style="color: #10b981; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">🌿 Mindful Living Departments</span>
        <h2 class="font-playfair italic" style="font-size: 2.3rem; color: #ffffff; margin-top: 0.4rem;">Shop by Category</h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Curated everyday alternatives made exclusively from natural bamboo, wood, cotton, and recycled paper.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
        <?php foreach ($categories as $cat): ?>
          <a href="<?php echo BASE_URL; ?>/user/index.php?category=<?php echo $cat['id']; ?>#catalog" class="product-card" style="padding: 1.75rem; text-decoration: none; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <span style="color: #10b981; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Department 0<?php echo $cat['id']; ?></span>
              <h3 class="font-playfair italic" style="color: #ffffff; font-size: 1.35rem; margin: 0.5rem 0 0.75rem;"><?php echo sanitize($cat['name']); ?></h3>
              <p style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.5;"><?php echo sanitize($cat['description']); ?></p>
            </div>
            <div style="margin-top: 1.5rem; color: #10b981; font-size: 0.88rem; font-weight: 600;">
              Explore Department &rarr;
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 2. Eco Catalog / Featured Products -->
    <section id="catalog" style="margin-bottom: 5rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <div>
          <span style="color: #10b981; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">🌱 Certified Sustainable Catalog</span>
          <h2 class="font-playfair italic" style="font-size: 2.2rem; color: #ffffff; margin-top: 0.3rem;">Everyday Eco Essentials</h2>
          <p style="color: var(--text-muted); font-size: 0.92rem;">Showing <?php echo count($products); ?> non-electronic, plastic-free alternatives</p>
        </div>

        <!-- Search & Filter Form -->
        <form method="GET" action="<?php echo BASE_URL; ?>/user/index.php#catalog" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <?php if ($selectedCat > 0): ?>
            <input type="hidden" name="category" value="<?php echo $selectedCat; ?>">
          <?php endif; ?>

          <input type="text" name="search" class="form-control" placeholder="Search eco products..." value="<?php echo sanitize($search); ?>" style="width: 210px;">
          
          <select name="sort" class="form-control" style="width: 170px;" onchange="this.form.submit()">
            <option value="featured" <?php echo $sort === 'featured' ? 'selected' : ''; ?>>Featured First</option>
            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
          </select>

          <button type="submit" class="btn btn-primary btn-sm" style="background: #10b981;">Search</button>
          <?php if (!empty($search) || $selectedCat > 0 || $sort !== 'featured'): ?>
            <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" class="btn btn-secondary btn-sm">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <!-- Category Filter Pills -->
      <div style="display: flex; gap: 0.6rem; overflow-x: auto; padding-bottom: 0.75rem; margin-bottom: 2.5rem;">
        <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" class="btn btn-sm <?php echo $selectedCat === 0 ? 'btn-primary' : 'btn-secondary'; ?>" <?php echo $selectedCat === 0 ? 'style="background: #10b981;"' : ''; ?>>
          All Products (<?php echo count($products); ?>)
        </a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?php echo BASE_URL; ?>/user/index.php?category=<?php echo $cat['id']; ?>#catalog" class="btn btn-sm <?php echo $selectedCat === (int)$cat['id'] ? 'btn-primary' : 'btn-secondary'; ?>" <?php echo $selectedCat === (int)$cat['id'] ? 'style="background: #10b981;"' : ''; ?>>
            <?php echo sanitize($cat['name']); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Product Cards Grid -->
      <?php if (empty($products)): ?>
        <div style="text-align: center; padding: 4rem 1.5rem; background: var(--dark-card); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
          <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 1.5rem;">No sustainable products found matching your search.</p>
          <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" class="btn btn-primary" style="background: #10b981;">Clear Filters</a>
        </div>
      <?php else: ?>
        <div class="products-grid">
          <?php foreach ($products as $prod): ?>
            <div class="product-card">
              <div class="product-image-box">
                <img src="<?php echo sanitize($prod['image_url']); ?>" alt="<?php echo sanitize($prod['name']); ?>" loading="lazy">
                <?php if ($prod['featured']): ?>
                  <span class="product-badge" style="background: #10b981;">Eco Choice</span>
                <?php endif; ?>
              </div>
              <div class="product-body">
                <span class="product-category-tag" style="color: #10b981;"><?php echo sanitize($prod['category_name']); ?></span>
                <h3 class="product-title">
                  <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $prod['id']; ?>">
                    <?php echo sanitize($prod['name']); ?>
                  </a>
                </h3>
                <p class="product-excerpt"><?php echo sanitize($prod['short_description']); ?></p>
                <div class="product-foot">
                  <span class="product-price-val"><?php echo formatPrice($prod['price']); ?></span>
                  <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $prod['id']; ?>" class="btn btn-primary btn-sm" style="background: #10b981;">
                    View Details
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- 3. Popular Under ₹299 / Everyday Affordable Swaps -->
    <section style="margin-bottom: 5rem; background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 3rem 2.5rem; box-shadow: var(--shadow-card);">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
          <span style="color: #10b981; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">💚 Accessible Sustainable Swaps</span>
          <h2 class="font-playfair italic" style="font-size: 2rem; color: #ffffff; margin-top: 0.3rem;">Popular Under ₹299</h2>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Simple, pocket-friendly swaps that start your zero-waste journey today.</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/user/index.php?sort=price_asc#catalog" style="color: #10b981; font-size: 0.9rem; font-weight: 600; text-decoration: none;">View Budget Swaps &rarr;</a>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem;">
        <?php foreach ($budgetProducts as $bProd): ?>
          <div style="background: var(--dark-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden; display: flex; flex-direction: column; transition: var(--transition);" onmouseover="this.style.borderColor='#10b981';" onmouseout="this.style.borderColor='rgba(255,255,255,0.1)';">
            <div style="height: 160px; overflow: hidden; background: #000;">
              <img src="<?php echo sanitize($bProd['image_url']); ?>" alt="<?php echo sanitize($bProd['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 1.25rem; display: flex; flex-direction: column; flex: 1;">
              <span style="font-size: 0.72rem; font-weight: 700; color: #10b981; text-transform: uppercase;"><?php echo sanitize($bProd['category_name']); ?></span>
              <h4 style="font-size: 1rem; font-weight: 600; color: #fff; margin: 0.35rem 0 0.6rem;"><?php echo sanitize($bProd['name']); ?></h4>
              <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">
                <strong style="color: #ffffff; font-size: 1.15rem;"><?php echo formatPrice($bProd['price']); ?></strong>
                <a href="<?php echo BASE_URL; ?>/user/products/product_details.php?id=<?php echo $bProd['id']; ?>" class="btn btn-secondary btn-sm">View</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 4. Why EcoNest? -->
    <section style="margin-bottom: 5rem;">
      <div style="text-align: center; max-width: 600px; margin: 0 auto 3rem;">
        <span style="color: #10b981; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">🌍 Our Core Pillars</span>
        <h2 class="font-playfair italic" style="font-size: 2.3rem; color: #ffffff; margin-top: 0.4rem;">Why EcoNest?</h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;">🌱</div>
          <h3 class="font-playfair italic" style="font-size: 1.25rem; color: #fff; margin-bottom: 0.5rem;">Sustainable Materials</h3>
          <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">Every product is crafted from bamboo, neem wood, raw jute, unbleached cotton, or seed paper.</p>
        </div>

        <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;">🔁</div>
          <h3 class="font-playfair italic" style="font-size: 1.25rem; color: #fff; margin-bottom: 0.5rem;">Reusable by Design</h3>
          <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">Engineered for durability so you can replace thousands of single-use disposable plastics over years of use.</p>
        </div>

        <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;">📦</div>
          <h3 class="font-playfair italic" style="font-size: 1.25rem; color: #fff; margin-bottom: 0.5rem;">Conscious Shopping</h3>
          <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">Delivered in 100% recyclable kraft boxes sealed with water-activated paper tape and zero plastic padding.</p>
        </div>

        <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;">🏷️</div>
          <h3 class="font-playfair italic" style="font-size: 1.25rem; color: #fff; margin-bottom: 0.5rem;">Everyday Affordability</h3>
          <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">Sustainable choices shouldn't be a luxury. We offer realistic pricing so anyone can make eco-friendly swaps.</p>
        </div>
      </div>
    </section>

    <!-- 5. Sustainability Message Banner -->
    <section style="background: linear-gradient(135deg, #0d2820 0%, #10261f 100%); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: var(--radius-lg); padding: 3.5rem 2rem; text-align: center; margin-bottom: 5rem;">
      <h2 class="font-playfair italic" style="font-size: 2.4rem; color: #ffffff; margin-bottom: 0.75rem;">
        “Better products. Better habits. Better planet.”
      </h2>
      <p style="color: rgba(255, 255, 255, 0.75); font-size: 1.05rem; max-width: 600px; margin: 0 auto 2rem;">
        We believe conscious living begins with the small tools you touch every day — from your morning toothbrush to your evening market bag.
      </p>
      <a href="#catalog" class="btn btn-primary" style="background: #10b981; padding: 0.85rem 2rem;">
        Make Your Next Purchase a Greener One &rarr;
      </a>
    </section>

  </div>

  <!-- Professional Footer -->
  <footer class="site-footer">
    <div class="container">
      <div style="display: flex; align-items: center; justify-content: center; gap: 0.6rem; margin-bottom: 1rem;">
        <svg width="24" height="24" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="font-playfair italic" style="color: #fff; font-size: 1.4rem;">EcoNest</span>
      </div>
      <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 580px; margin: 0 auto 1.5rem;">
        A specialized sustainable products store promoting reusable, non-electronic, everyday eco-friendly alternatives.
      </p>
      <div style="display: flex; justify-content: center; gap: 1.5rem; margin-bottom: 1.5rem; font-size: 0.85rem;">
        <a href="<?php echo BASE_URL; ?>/user/index.php" style="color: var(--text-muted); text-decoration: none;">Home</a>
        <a href="<?php echo BASE_URL; ?>/user/index.php#catalog" style="color: var(--text-muted); text-decoration: none;">Catalog</a>
        <a href="<?php echo BASE_URL; ?>/user/cart.php" style="color: var(--text-muted); text-decoration: none;">Cart</a>
        <a href="<?php echo BASE_URL; ?>/admin/login.php" style="color: var(--text-muted); text-decoration: none;">Admin Access</a>
      </div>
      <div style="color: rgba(255, 255, 255, 0.4); font-size: 0.78rem;">
        &copy; <?php echo date('Y'); ?> EcoNest — Sustainable Everyday Living. College Project Architecture.
      </div>
    </div>
  </footer>

  <script src="<?php echo BASE_URL; ?>/js/script.js"></script>
</body>
</html>
