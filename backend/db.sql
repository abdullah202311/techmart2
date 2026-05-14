-- Techmart MySQL schema and sample data
CREATE DATABASE IF NOT EXISTS `techmart` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `techmart`;

DROP TABLE IF EXISTS `subcategories`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;

CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `icon` VARCHAR(100) NOT NULL,
  `image` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `subcategories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `original_price` DECIMAL(10,2) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `rating` DECIMAL(3,2) NOT NULL DEFAULT 4.5,
  `specs_json` JSON NOT NULL,
  `colors_json` JSON NOT NULL,
  `category_slug` VARCHAR(100) NOT NULL,
  `subcategory_slug` VARCHAR(100) NOT NULL,
  `is_on_sale` TINYINT(1) NOT NULL DEFAULT 0,
  `is_new_arrival` TINYINT(1) NOT NULL DEFAULT 0,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    color VARCHAR(100),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id)
    REFERENCES orders(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS expenses (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    description TEXT NOT NULL,
    amount REAL NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`, `slug`, `icon`, `image`) VALUES
('Smartphones', 'smartphones', 'Smartphone', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop'),
('Cases & Covers', 'cases-covers', 'Shield', 'https://images.unsplash.com/photo-1601593346740-925612772716?w=400&h=400&fit=crop'),
('Screen Protectors', 'screen-protectors', 'Layers', 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400&h=400&fit=crop'),
('Chargers & Power', 'chargers-power', 'Zap', 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400&h=400&fit=crop'),
('Headphones & Audio', 'headphones-audio', 'Headphones', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'),
('Tablets & Wearables', 'tablets-wearables', 'Tablet', 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=400&fit=crop'),
('Spare Parts & Repair', 'spare-parts', 'Wrench', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=400&h=400&fit=crop'),
('Mobile Gadgets', 'mobile-gadgets', 'Aperture', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop');

INSERT INTO `subcategories` (`category_id`, `name`, `slug`) VALUES
(1, 'Android', 'android'),
(1, 'iOS', 'ios'),
(1, 'Foldable', 'foldable'),
(2, 'iPhone Cases', 'iphone-cases'),
(2, 'Samsung Cases', 'samsung-cases'),
(2, 'Universal Cases', 'universal-cases'),
(3, 'Tempered Glass', 'tempered-glass'),
(3, 'Film Protectors', 'film-protectors'),
(4, 'Wall Chargers', 'wall-chargers'),
(4, 'Wireless Chargers', 'wireless-chargers'),
(4, 'Power Banks', 'power-banks'),
(4, 'Cables & Adapters', 'cables-adapters'),
(5, 'Wireless Earbuds', 'wireless-earbuds'),
(5, 'Over-Ear Headphones', 'over-ear'),
(5, 'Bluetooth Speakers', 'bluetooth-speakers'),
(6, 'Tablets', 'tablets'),
(6, 'Smartwatches', 'smartwatches'),
(6, 'Fitness Trackers', 'fitness-trackers'),
(7, 'Screens & Displays', 'screens-displays'),
(7, 'Batteries', 'batteries'),
(7, 'Repair Kits', 'repair-kits'),
(8, 'Phone Holders & Stands', 'holders-stands'),
(8, 'Selfie Sticks & Stabilizers', 'selfie-stabilizers'),
(8, 'Car Mounts', 'car-mounts');

INSERT INTO `products` (`name`, `brand`, `price`, `original_price`, `image`, `rating`, `specs_json`, `colors_json`, `category_slug`, `subcategory_slug`, `is_on_sale`, `is_new_arrival`, `description`) VALUES
('iPhone 15 Pro Max', 'Apple', 1199.00, NULL, 'https://images.unsplash.com/photo-1696446701796-da61225697cc?w=800&q=80', 4.90, '{"Screen":"6.7 \" Super Retina XDR OLED","Processor":"A17 Pro","RAM":"8GB","Storage":"256GB","Battery":"4422 mAh","Camera":"48MP + 12MP UW + 12MP Tele (5x)"}', '["Natural Titanium","Blue Titanium","White Titanium","Black Titanium"]', 'smartphones', 'ios', 0, 1, 'The flagship iPhone with ProMotion display, advanced camera system, and titanium frame for luxury performance.'),
('Samsung Galaxy S24 Ultra', 'Samsung', 1099.00, 1249.00, 'https://images.unsplash.com/photo-1701990946373-01a1326fa43d?w=800&q=80', 4.85, '{"Screen":"6.8 \" Dynamic AMOLED 2X","Processor":"Snapdragon 8 Gen 3","RAM":"12GB","Storage":"256GB","Battery":"5000 mAh","Camera":"200MP + 12MP + 10MP + 10MP"}', '["Phantom Black","Cream","Violet"]', 'smartphones', 'android', 1, 0, 'Premium Android flagship with an S Pen, powerful camera system, and long battery life.'),
('Google Pixel 8 Pro', 'Google', 899.00, NULL, 'https://images.unsplash.com/photo-1714374706438-8c1d7d161f9a?w=800&q=80', 4.78, '{"Screen":"6.7 \" LTPO OLED","Processor":"Google Tensor G3","RAM":"12GB","Storage":"128GB","Battery":"5050 mAh","Camera":"50MP + 48MP + 48MP"}', '["Bay","Porcelain","Obsidian"]', 'smartphones', 'android', 0, 1, 'Google''s smartest camera phone with advanced AI features and clean Android experience.'),
('AirPods Pro 2', 'Apple', 249.00, 279.00, 'https://images.unsplash.com/photo-1598454444991-7c7d2aac8fb2?w=800&q=80', 4.72, '{"Battery":"Up to 6 hours","Noise Cancellation":"Active ANC","Compatibility":"iOS and Android","Water Resistance":"IPX4","Case":"MagSafe charging case"}', '["White"]', 'headphones-audio', 'wireless-earbuds', 1, 0, 'Adaptive noise cancellation, immersive spatial audio, and a comfortable in-ear design.'),
('Apple Watch Series 9', 'Apple', 399.00, NULL, 'https://images.unsplash.com/photo-1685574773133-db49d5d7b163?w=800&q=80', 4.80, '{"Screen":"1.9 \" Retina OLED","Processor":"S9","Storage":"32GB","Battery":"18 hours","Water Resistance":"50m"}', '["Silver","Graphite","Rose Gold"]', 'tablets-wearables', 'smartwatches', 0, 1, 'Health and fitness companion with advanced sensors and seamless Apple integration.'),
('MagSafe Battery Pack', 'Apple', 129.00, NULL, 'https://images.unsplash.com/photo-1624220229250-fcbd3138982d?w=800&q=80', 4.50, '{"Capacity":"1460 mAh","Connection":"MagSafe","Compatibility":"iPhone 12 and newer","Weight":"145g"}', '["White"]', 'chargers-power', 'wireless-chargers', 0, 0, 'Magnetic battery pack that attaches directly to iPhone for portable top-up power.'),
('iPhone 15 Leather Case', 'Apple', 69.00, NULL, 'https://images.unsplash.com/photo-1505740106531-4243f3831d5d?w=800&q=80', 4.60, '{"Material":"Leather","Compatibility":"iPhone 15","Protection":"Shock absorption","Style":"Slim fit"}', '["Black","Baltic Blue","Saddle Brown"]', 'cases-covers', 'iphone-cases', 0, 0, 'Premium leather case designed to protect your iPhone while maintaining a thin profile.'),
('Tempered Glass Screen Protector', 'Belkin', 25.00, NULL, 'https://images.unsplash.com/photo-1595433562696-50e5ae2f5d57?w=800&q=80', 4.30, '{"Material":"Tempered glass","Thickness":"0.33mm","Coverage":"Edge-to-edge","Durability":"9H hardness"}', '["Clear"]', 'screen-protectors', 'tempered-glass', 0, 0, 'High-clarity glass protector that keeps your screen safe from scratches and drops.'),
('Anker 65W USB-C Charger', 'Anker', 39.00, NULL, 'https://images.unsplash.com/photo-1611930878-0bcf5e960b5d?w=800&q=80', 4.55, '{"Output":"65W USB-C","Ports":"1 x USB-C","Compatibility":"Laptops and phones","Fast Charge":"Power Delivery"}', '["Black"]', 'chargers-power', 'wall-chargers', 0, 0, 'Compact charger for fast charging phones, tablets, and laptops with USB-C Power Delivery.'),
('Wireless Charging Pad', 'Samsung', 59.00, NULL, 'https://images.unsplash.com/photo-1527430253228-e93688616381?w=800&q=80', 4.40, '{"Output":"15W","Compatibility":"Qi-enabled devices","Design":"Slim","Indicator":"LED"}', '["Black","White"]', 'chargers-power', 'wireless-chargers', 0, 0, 'Sleek wireless pad that charges compatible devices quickly and safely.'),
('Universal Phone Stand', 'Twelve South', 45.00, NULL, 'https://images.unsplash.com/photo-1519222970733-f546218fa6d6?w=800&q=80', 4.35, '{"Type":"Desktop stand","Material":"Aluminum","Compatibility":"All phones","Angle":"Adjustable"}', '["Silver","Black"]', 'mobile-gadgets', 'holders-stands', 0, 0, 'Portable phone stand with adjustable viewing angles for desks and offices.');
