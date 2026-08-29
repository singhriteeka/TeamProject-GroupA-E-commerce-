-- ==========================================================
-- EcoNest — Complete Sustainable Products Store Schema
-- 6 Approved Categories & 100% Eco-Friendly Everyday Catalog
-- Database: econest_db
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `econest_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `econest_db`;

DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `admins`;

-- 1. Admins Table
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Categories Table (Strictly the 6 Approved Categories)
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_category_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Products Table
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `short_description` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `material` VARCHAR(100) NOT NULL DEFAULT 'Natural Sustainable Material',
  `price` DECIMAL(10,2) NOT NULL,
  `stock_quantity` INT NOT NULL DEFAULT 0,
  `image_url` VARCHAR(500) NOT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_product_slug` (`slug`),
  KEY `idx_product_category` (`category_id`),
  KEY `idx_product_featured` (`featured`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Orders Table
CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(30) NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_email` VARCHAR(150) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `state` VARCHAR(80) NOT NULL DEFAULT 'State',
  `postal_code` VARCHAR(20) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Cash on Delivery',
  `order_status` ENUM('Pending', 'Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_code` (`order_code`),
  KEY `idx_order_status` (`order_status`),
  KEY `idx_order_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Order Items Table
CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NULL,
  `product_name` VARCHAR(180) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- SEED DATA
-- ==========================================================

-- Admin: admin@econest.com / admin123
INSERT INTO `admins` (`fullname`, `email`, `password`) VALUES
('EcoNest Administrator', 'admin@econest.com', '$2y$10$tZkW8K.s8x0bL5m/7V.tCO5O7p0GvYn2L4sC2nZ3U1v3s9dK9l6hW');

-- 6 Approved Eco Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Reusable Living', 'reusable-living', 'Stainless steel, glass & bamboo flasks, travel mugs, cutlery and zero-waste food containers.'),
(2, 'Bamboo & Wooden Products', 'bamboo-wooden', 'Antimicrobial bamboo toothbrushes, neem combs, wooden coasters, and artisan organizers.'),
(3, 'Eco Stationery', 'eco-stationery', 'Handmade seed paper diaries, plantable herb pencils, recycled kraft journals, and bamboo pens.'),
(4, 'Reusable Bags', 'reusable-bags', 'Organic cotton market totes, raw jute produce mesh bags, and biodegradable carrier bags.'),
(5, 'Sustainable Kitchen', 'sustainable-kitchen', 'Beeswax food wraps, reclaimed coconut shell bowls, and bamboo dish scrubbers.'),
(6, 'Personal Care & Daily Essentials', 'personal-care-daily-essentials', 'Natural sisal scrubbers, organic cotton makeup pads, and handcrafted soap dishes.');

-- 18 Sustainable Products
INSERT INTO `products` (`category_id`, `name`, `slug`, `short_description`, `description`, `material`, `price`, `stock_quantity`, `image_url`, `featured`) VALUES
-- 1. Reusable Living
(1, 'Evergreen Stainless Steel Bottle (750ml)', 'evergreen-stainless-steel-bottle-750ml', 'Double-wall vacuum insulated flask that keeps drinks cold 24h or hot 12h.', 'Crafted from food-grade 18/8 stainless steel, this reusable bottle eliminates single-use plastics from your commute. Includes a leak-proof bamboo cap and carry loop.', '18/8 Stainless Steel & Bamboo', 19.99, 45, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80', 1),
(1, 'TerraGlass Water Bottle with Silicone Grip', 'terraglass-water-bottle-silicone-grip', 'Pure borosilicate glass with non-slip protective silicone sleeve.', 'Offers crystal-clear taste with zero chemical leaching. Designed for desk, yoga, and travel with a wide-mouth opening for ice cubes and fruit infusions.', 'Borosilicate Glass & Silicone', 14.50, 30, 'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=800&q=80', 0),
(1, 'PureBamboo Insulated Flask with Tea Infuser', 'purebamboo-insulated-flask-tea-infuser', 'Natural Moso bamboo casing with loose-leaf tea strainer basket.', 'An organic bamboo travel tumbler with 304 food-grade stainless interior. Includes a precision 2-piece tea infuser basket for loose leaves and herbal infusions.', 'Natural Bamboo & 304 Steel', 24.99, 25, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80', 1),

-- 2. Bamboo & Wooden Products
(2, 'WoodNest Handcrafted Neem Wood Comb', 'woodnest-handcrafted-neem-wood-comb', 'Static-free medicinal neem wood comb that conditions hair naturally.', 'Hand-carved from discarded neem wood branches. The wide rounded teeth glide through hair without snagging, distributing scalp oils and preventing plastic comb micro-frizz.', '100% Indian Neem Wood', 3.50, 80, 'https://images.unsplash.com/photo-1590439471364-192aa70c0b53?auto=format&fit=crop&w=800&q=80', 0),
(2, 'Artisan Acacia Wood Coaster Set (Pack of 4)', 'artisan-acacia-wood-coasters-set', 'Solid acacia hardwood coasters with natural organic grain patterns.', 'Sustainably crafted from pruned acacia trees. Each coaster features unique warm natural grain and protects tabletops with non-scratch cork backing.', 'Solid Acacia Wood & Cork', 12.00, 40, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80', 0),
(2, 'Natural Slotted Bamboo Soap Dish', 'natural-slotted-bamboo-soap-dish', 'Dual-tier slotted bamboo tray to maximize organic bar soap longevity.', 'Designed with ventilation channels that drain excess moisture away from shampoo and soap bars, keeping them dry and firm.', 'Organic Moso Bamboo', 4.50, 95, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80', 1),

-- 3. Eco Stationery
(3, 'PlantWrite Seed Paper Notebook (A5)', 'plantwrite-seed-paper-notebook-a5', 'Recycled cotton paper notebook with living wildflower seed cover.', 'Contains 100 blank chlorine-free recycled pages. Once filled, plant the cover in soil, water daily, and watch colorful pollinator wildflowers bloom!', 'Plantable Wildflower Seed Paper', 9.99, 65, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80', 1),
(3, 'ReLeaf Recycled Kraft Bullet Journal', 'releaf-recycled-kraft-bullet-journal', '100% post-consumer recycled paper with dotted grid for mindful planning.', 'Heavyweight bleed-proof 120gsm recycled pages bound with unbleached cotton stitching and a natural hemp bookmark ribbon.', 'Post-Consumer Recycled Paper', 8.50, 50, 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?auto=format&fit=crop&w=800&q=80', 0),
(3, 'Sprout Plantable Herb Seed Pencils (Pack of 5)', 'sprout-plantable-herb-seed-pencils-pack', 'FSC-certified cedar pencils with biodegradable herb seed capsules at the tip.', 'When your pencil is too short to write with, plant the stub in a pot. Grow fresh basil, mint, coriander, and chia on your windowsill.', 'FSC Cedar & Herb Seeds', 4.00, 110, 'https://images.unsplash.com/photo-1585336261026-4186685b68e2?auto=format&fit=crop&w=800&q=80', 1),

-- 4. Reusable Bags
(4, 'EarthKind Heavyweight Organic Cotton Market Tote', 'earthkind-heavyweight-organic-cotton-tote', 'Durable 16oz fair-trade cotton canvas tote with reinforced shoulder straps.', 'Generously sized for grocery runs, books, or beach days. Features inner zippered pocket for keys and phone. Replaces hundreds of plastic bags.', '100% GOTS Certified Cotton', 11.00, 55, 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=800&q=80', 1),
(4, 'Natural Raw Jute Produce Mesh Bags (Set of 4)', 'natural-raw-jute-produce-mesh-bags', 'Breathable zero-waste drawstring produce bags for fruits and veggies.', 'Keep greens and vegetables fresh in the fridge longer. Machine washable, chemical-free raw jute mesh with tare-weight label sewn in.', 'Raw Biodegradable Jute Mesh', 7.50, 70, 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80', 0),
(4, 'Unbleached Cotton Drawstring Bulk Food Bag', 'unbleached-cotton-drawstring-bulk-bag', 'Lightweight breathable cotton bag for grains, pulses, and bakery bread.', 'Eliminates plastic shopping film at farmers markets and grocery bulk bins. Easy drawcord cinch lock and machine washable.', '100% Unbleached Cotton', 3.99, 85, 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=800&q=80', 0),

-- 5. Sustainable Kitchen
(5, 'GreenWrap Organic Beeswax Food Wraps (Pack of 3)', 'greenwrap-organic-beeswax-food-wraps-3pack', 'Natural cotton infused with beeswax and jojoba oil to replace plastic cling film.', 'Warm with your hands to mold over bowls, half-cut lemons, sandwiches, or cheese. Washable with cool water and reusable for over 12 months.', 'Organic Cotton, Beeswax & Jojoba', 13.50, 50, 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=800&q=80', 1),
(5, 'Reclaimed Coconut Shell Breakfast Bowl & Spoon', 'reclaimed-coconut-shell-breakfast-bowl', 'Smooth polished coconut shell paired with handcrafted wooden spoon.', 'Reclaimed from discarded coconut shells and polished with organic virgin coconut oil. Ideal for smoothie bowls, oatmeal, and fresh salads.', 'Reclaimed Coconut Shell', 9.50, 40, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80', 0),
(5, 'EcoCutlery Bamboo Travel Utensil Kit with Pouch', 'ecocutlery-bamboo-travel-utensil-kit', 'Compact fork, spoon, knife, straw, and cleaning brush in washable linen pouch.', 'Carry your own zero-waste cutlery anywhere. Lightweight, durable, and polished with organic vegetable oil.', 'Moso Bamboo & Linen Pouch', 4.99, 90, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0),

-- 6. Personal Care & Daily Essentials
(6, 'PureBamboo Charcoal Soft Toothbrush (Pack of 4)', 'purebamboo-charcoal-toothbrush-4pack', 'Biodegradable bamboo handle with activated charcoal bristles.', 'Ergonomic water-resistant bamboo handle that naturally resists bacteria. Soft bristles infused with charcoal for gentle everyday plaque removal.', 'Compostable Bamboo & Charcoal', 4.99, 100, 'https://images.unsplash.com/photo-1607613009820-a29f7bb81c04?auto=format&fit=crop&w=800&q=80', 1),
(6, 'Organic Cotton Reusable Makeup Removal Pads (Pack of 8)', 'organic-cotton-makeup-removal-pads-8pack', 'Double-sided velvety soft bamboo cotton rounds with mesh wash bag.', 'Ditch single-use cotton balls. Washable, gentle on sensitive skin, and includes a zippered cotton laundry bag for machine washing.', 'Bamboo Cotton Fleece', 8.00, 60, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80', 0),
(6, 'Natural Loofah & Sisal Body Scrubber (Pack of 2)', 'natural-loofah-sisal-body-scrubber-2pack', '100% plant-derived exfoliating bath scrubber with cotton hand strap.', 'Grown from dried loofah gourds and sisal fibers. Naturally exfoliates dead skin cells and softens in warm bath water. 100% home compostable.', 'Dried Loofah Gourd & Sisal', 4.25, 75, 'https://images.unsplash.com/photo-1590439471364-192aa70c0b53?auto=format&fit=crop&w=800&q=80', 0);