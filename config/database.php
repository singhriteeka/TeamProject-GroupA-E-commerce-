<?php
/**
 * =========================================================================
 * 1. ⚙️ Configuration & Database Section
 * File: config/database.php
 * =========================================================================
 * Purpose: Handles the connection between the EcoNest website and MySQL database.
 * Responsibilities:
 * - Establish database connection using PDO with prepared statements.
 * - Store database configuration constants.
 * - Handle connection errors gracefully with SQLite automatic fallback.
 * - Provide shared helper functions (sanitize, formatPrice, checkAdminAuth, getCartCount, flash messages).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'econest_db');
define('DB_PORT', '3306');

// Dynamic Base URL Calculation
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace(chr(92), '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseDir = preg_replace('#/(admin|config|css|js|user).*$#', '', $scriptName);
define('BASE_URL', rtrim($protocol . $host . $baseDir, '/'));

/**
 * Returns active PDO Database connection with prepared statement support
 */
function getDBConnection() {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    // 1. Attempt MySQL connection (standard XAMPP MySQL)
    $passwordsToTry = [DB_PASS, 'root', 'admin', '123456', 'password'];
    foreach ($passwordsToTry as $pass) {
        try {
            $testPdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT, DB_USER, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            $testPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $testPdo->exec("USE `" . DB_NAME . "`");
            
            $check = $testPdo->query("SHOW TABLES LIKE 'products'")->fetchAll();
            $catCount = 0;
            if (!empty($check)) {
                $catCount = (int)$testPdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
            }

            if (empty($check) || $catCount != 6) {
                $sqlFile = __DIR__ . '/../schema.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    $testPdo->exec($sql);
                }
            }

            $pdo = $testPdo;
            return $pdo;
        } catch (Exception $e) {
            // Try next password or fallback
        }
    }

    // 2. Fallback: SQLite database for zero-config instant local browser execution
    $sqliteFile = __DIR__ . '/../ecommerce.sqlite';
    $isNew = !file_exists($sqliteFile);
    
    $pdo = new PDO('sqlite:' . $sqliteFile, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    if ($isNew) {
        seedEcoNestDatabase($pdo);
    } else {
        $catCount = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        if ($catCount != 6) {
            seedEcoNestDatabase($pdo);
        }
    }

    return $pdo;
}

/**
 * Seed EcoNest Database with the 6 Approved Categories & 18 Products
 */
function seedEcoNestDatabase($pdo) {
    $pdo->exec("
        DROP TABLE IF EXISTS order_items;
        DROP TABLE IF EXISTS orders;
        DROP TABLE IF EXISTS products;
        DROP TABLE IF EXISTS categories;
        DROP TABLE IF EXISTS admins;

        CREATE TABLE admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            fullname TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            description TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            short_description TEXT NOT NULL,
            description TEXT NOT NULL,
            material TEXT NOT NULL DEFAULT 'Natural Sustainable Material',
            price REAL NOT NULL,
            stock_quantity INTEGER NOT NULL DEFAULT 0,
            image_url TEXT NOT NULL,
            featured INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
        );

        CREATE TABLE orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_code TEXT NOT NULL UNIQUE,
            customer_name TEXT NOT NULL,
            customer_email TEXT NOT NULL,
            customer_phone TEXT NOT NULL,
            shipping_address TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL DEFAULT 'State',
            postal_code TEXT NOT NULL,
            total_amount REAL NOT NULL,
            payment_method TEXT NOT NULL DEFAULT 'Cash on Delivery',
            order_status TEXT NOT NULL DEFAULT 'Pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            product_id INTEGER,
            product_name TEXT NOT NULL,
            unit_price REAL NOT NULL,
            quantity INTEGER NOT NULL DEFAULT 1,
            subtotal REAL NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
        );
    ");

    // Admin: admin@econest.com / admin123
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO admins (fullname, email, password) VALUES (?, ?, ?)");
    $stmt->execute(['EcoNest Administrator', 'admin@econest.com', $hash]);

    // 6 Strict Approved Categories
    $categories = [
        [1, 'Reusable Living', 'reusable-living', 'Stainless steel, glass & bamboo flasks, travel mugs, cutlery and zero-waste food containers.'],
        [2, 'Bamboo & Wooden Products', 'bamboo-wooden', 'Antimicrobial bamboo toothbrushes, neem combs, wooden coasters, and artisan organizers.'],
        [3, 'Eco Stationery', 'eco-stationery', 'Handmade seed paper diaries, plantable herb pencils, recycled kraft journals, and bamboo pens.'],
        [4, 'Reusable Bags', 'reusable-bags', 'Organic cotton market totes, raw jute produce mesh bags, and biodegradable carrier bags.'],
        [5, 'Sustainable Kitchen', 'sustainable-kitchen', 'Beeswax food wraps, reclaimed coconut shell bowls, and bamboo dish scrubbers.'],
        [6, 'Personal Care & Daily Essentials', 'personal-care-daily-essentials', 'Natural sisal scrubbers, organic cotton makeup pads, and handcrafted soap dishes.']
    ];
    $catStmt = $pdo->prepare("INSERT INTO categories (id, name, slug, description) VALUES (?, ?, ?, ?)");
    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }

    // 18 Sustainable Everyday Products (Prices in ₹ INR)
    $products = [
        // 1. Reusable Living
        [1, 'Evergreen Stainless Steel Bottle (750ml)', 'evergreen-stainless-steel-bottle-750ml', 'Double-wall vacuum insulated flask that keeps drinks cold 24h or hot 12h.', 'Crafted from food-grade 18/8 stainless steel, this reusable bottle eliminates single-use plastics from your commute. Includes a leak-proof bamboo cap and carry loop.', '18/8 Stainless Steel & Bamboo', 499.00, 45, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80', 1],
        [1, 'TerraGlass Water Bottle with Silicone Grip', 'terraglass-water-bottle-silicone-grip', 'Pure borosilicate glass with non-slip protective silicone sleeve.', 'Offers crystal-clear taste with zero chemical leaching. Designed for desk, yoga, and travel with a wide-mouth opening for ice cubes and fruit infusions.', 'Borosilicate Glass & Silicone', 399.00, 30, 'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=800&q=80', 0],
        [1, 'PureBamboo Insulated Flask with Tea Infuser', 'purebamboo-insulated-flask-tea-infuser', 'Natural Moso bamboo casing with loose-leaf tea strainer basket.', 'An organic bamboo travel tumbler with 304 food-grade stainless interior. Includes a precision 2-piece tea infuser basket for loose leaves and herbal infusions.', 'Natural Bamboo & 304 Steel', 599.00, 25, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80', 1],

        // 2. Bamboo & Wooden Products
        [2, 'WoodNest Handcrafted Neem Wood Comb', 'woodnest-handcrafted-neem-wood-comb', 'Static-free medicinal neem wood comb that conditions hair naturally.', 'Hand-carved from discarded neem wood branches. The wide rounded teeth glide through hair without snagging, distributing scalp oils and preventing plastic comb micro-frizz.', '100% Indian Neem Wood', 199.00, 80, 'https://images.unsplash.com/photo-1590439471364-192aa70c0b53?auto=format&fit=crop&w=800&q=80', 0],
        [2, 'Artisan Acacia Wood Coaster Set (Pack of 4)', 'artisan-acacia-wood-coasters-set', 'Solid acacia hardwood coasters with natural organic grain patterns.', 'Sustainably crafted from pruned acacia trees. Each coaster features unique warm natural grain and protects tabletops with non-scratch cork backing.', 'Solid Acacia Wood & Cork', 349.00, 40, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80', 0],
        [2, 'Natural Slotted Bamboo Soap Dish', 'natural-slotted-bamboo-soap-dish', 'Dual-tier slotted bamboo tray to maximize organic bar soap longevity.', 'Designed with ventilation channels that drain excess moisture away from shampoo and soap bars, keeping them dry and firm.', 'Organic Moso Bamboo', 249.00, 95, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80', 1],

        // 3. Eco Stationery
        [3, 'PlantWrite Seed Paper Notebook (A5)', 'plantwrite-seed-paper-notebook-a5', 'Recycled cotton paper notebook with living wildflower seed cover.', 'Contains 100 blank chlorine-free recycled pages. Once filled, plant the cover in soil, water daily, and watch colorful pollinator wildflowers bloom!', 'Plantable Wildflower Seed Paper', 299.00, 65, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80', 1],
        [3, 'ReLeaf Recycled Kraft Bullet Journal', 'releaf-recycled-kraft-bullet-journal', '100% post-consumer recycled paper with dotted grid for mindful planning.', 'Heavyweight bleed-proof 120gsm recycled pages bound with unbleached cotton stitching and a natural hemp bookmark ribbon.', 'Post-Consumer Recycled Paper', 280.00, 50, 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?auto=format&fit=crop&w=800&q=80', 0],
        [3, 'Sprout Plantable Herb Seed Pencils (Pack of 5)', 'sprout-plantable-herb-seed-pencils-pack', 'FSC-certified cedar pencils with biodegradable herb seed capsules at the tip.', 'When your pencil is too short to write with, plant the stub in a pot. Grow fresh basil, mint, coriander, and chia on your windowsill.', 'FSC Cedar & Herb Seeds', 220.00, 110, 'https://images.unsplash.com/photo-1585336261026-4186685b68e2?auto=format&fit=crop&w=800&q=80', 1],

        // 4. Reusable Bags
        [4, 'EarthKind Heavyweight Organic Cotton Market Tote', 'earthkind-heavyweight-organic-cotton-tote', 'Durable 16oz fair-trade cotton canvas tote with reinforced shoulder straps.', 'Generously sized for grocery runs, books, or beach days. Features inner zippered pocket for keys and phone. Replaces hundreds of plastic bags.', '100% GOTS Certified Cotton', 320.00, 55, 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=800&q=80', 1],
        [4, 'Natural Raw Jute Produce Mesh Bags (Set of 4)', 'natural-raw-jute-produce-mesh-bags', 'Breathable zero-waste drawstring produce bags for fruits and veggies.', 'Keep greens and vegetables fresh in the fridge longer. Machine washable, chemical-free raw jute mesh with tare-weight label sewn in.', 'Raw Biodegradable Jute Mesh', 260.00, 70, 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80', 0],
        [4, 'Unbleached Cotton Drawstring Bulk Food Bag', 'unbleached-cotton-drawstring-bulk-bag', 'Lightweight breathable cotton bag for grains, pulses, and bakery bread.', 'Eliminates plastic shopping film at farmers markets and grocery bulk bins. Easy drawcord cinch lock and machine washable.', '100% Unbleached Cotton', 180.00, 85, 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=800&q=80', 0],

        // 5. Sustainable Kitchen
        [5, 'GreenWrap Organic Beeswax Food Wraps (Pack of 3)', 'greenwrap-organic-beeswax-food-wraps-3pack', 'Natural cotton infused with beeswax and jojoba oil to replace plastic cling film.', 'Warm with your hands to mold over bowls, half-cut lemons, sandwiches, or cheese. Washable with cool water and reusable for over 12 months.', 'Organic Cotton, Beeswax & Jojoba', 399.00, 50, 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=800&q=80', 1],
        [5, 'Reclaimed Coconut Shell Breakfast Bowl & Spoon', 'reclaimed-coconut-shell-breakfast-bowl', 'Smooth polished coconut shell paired with handcrafted wooden spoon.', 'Reclaimed from discarded coconut shells and polished with organic virgin coconut oil. Ideal for smoothie bowls, oatmeal, and fresh salads.', 'Reclaimed Coconut Shell', 299.00, 40, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80', 0],
        [5, 'EcoCutlery Bamboo Travel Utensil Kit with Pouch', 'ecocutlery-bamboo-travel-utensil-kit', 'Compact fork, spoon, knife, straw, and cleaning brush in washable linen pouch.', 'Carry your own zero-waste cutlery anywhere. Lightweight, durable, and polished with organic vegetable oil.', 'Moso Bamboo & Linen Pouch', 250.00, 90, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0],

        // 6. Personal Care & Daily Essentials
        [6, 'PureBamboo Charcoal Soft Toothbrush (Pack of 4)', 'purebamboo-charcoal-toothbrush-4pack', 'Biodegradable bamboo handle with activated charcoal bristles.', 'Ergonomic water-resistant bamboo handle that naturally resists bacteria. Soft bristles infused with charcoal for gentle everyday plaque removal.', 'Compostable Bamboo & Charcoal', 299.00, 100, 'https://images.unsplash.com/photo-1607613009820-a29f7bb81c04?auto=format&fit=crop&w=800&q=80', 1],
        [6, 'Organic Cotton Reusable Makeup Removal Pads (Pack of 8)', 'organic-cotton-makeup-removal-pads-8pack', 'Double-sided velvety soft bamboo cotton rounds with mesh wash bag.', 'Ditch single-use cotton balls. Washable, gentle on sensitive skin, and includes a zippered cotton laundry bag for machine washing.', 'Bamboo Cotton Fleece', 270.00, 60, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80', 0],
        [6, 'Natural Loofah & Sisal Body Scrubber (Pack of 2)', 'natural-loofah-sisal-body-scrubber-2pack', '100% plant-derived exfoliating bath scrubber with cotton hand strap.', 'Grown from dried loofah gourds and sisal fibers. Naturally exfoliates dead skin cells and softens in warm bath water. 100% home compostable.', 'Dried Loofah Gourd & Sisal', 190.00, 75, 'https://images.unsplash.com/photo-1590439471364-192aa70c0b53?auto=format&fit=crop&w=800&q=80', 0]
    ];

    $prodStmt = $pdo->prepare("
        INSERT INTO products (category_id, name, slug, short_description, description, material, price, stock_quantity, image_url, featured)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($products as $prod) {
        $prodStmt->execute($prod);
    }
}

/**
 * XSS Protection helper
 */
function sanitize($data) {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Currency Formatter (₹ INR / $)
 */
function formatPrice($amount) {
    return '₹' . number_format((float)$amount, 2);
}

/**
 * Admin Authentication Guard
 */
function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

/**
 * Flash Notification setter
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'text' => $message
    ];
}

/**
 * Flash Notification getter
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $msg;
    }
    return null;
}

/**
 * Shopping Cart Items Counter
 */
function getCartCount() {
    $count = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += (int)($item['quantity'] ?? 0);
        }
    }
    return $count;
}
