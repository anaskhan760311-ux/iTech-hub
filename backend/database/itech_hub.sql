-- ============================================================================
-- iTech Hub — Database schema and sample records
-- MySQL / MariaDB. Import with:  mysql -u root itech_hub < itech_hub.sql
-- ============================================================================

CREATE DATABASE IF NOT EXISTS itech_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE itech_hub;

-- ----------------------------------------------------------------------------
-- Users (customers & store admins)
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role         ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    phone        VARCHAR(20) DEFAULT NULL,
    address      TEXT DEFAULT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Product catalog
-- ----------------------------------------------------------------------------
CREATE TABLE products (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(150) NOT NULL,
    brand       VARCHAR(80) NOT NULL,
    category    ENUM('iphones', 'macbooks', 'windows-laptops', 'accessories') NOT NULL,
    sku         VARCHAR(60) NOT NULL UNIQUE,
    base_price  DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock       INT UNSIGNED NOT NULL DEFAULT 0,
    warranty    VARCHAR(100) DEFAULT NULL,
    delivery    VARCHAR(150) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    specs       TEXT DEFAULT NULL COMMENT 'JSON-encoded technical specifications',
    image       VARCHAR(255) DEFAULT NULL,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_products_category (category),
    KEY idx_products_active (is_active)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Orders
-- ----------------------------------------------------------------------------
CREATE TABLE orders (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_code    VARCHAR(20) NOT NULL UNIQUE,
    user_id       INT UNSIGNED DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    phone         VARCHAR(20) NOT NULL,
    address       TEXT NOT NULL,
    city          VARCHAR(60) NOT NULL,
    state         VARCHAR(60) NOT NULL,
    pincode       VARCHAR(10) NOT NULL,
    payment_method ENUM('upi', 'card_emi', 'cod') NOT NULL,
    subtotal      DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    total_amount  DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status        ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_orders_user (user_id),
    KEY idx_orders_status (status),
    KEY idx_orders_created (created_at),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Order line items (snapshot of cart at purchase time)
-- ----------------------------------------------------------------------------
CREATE TABLE order_items (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id    INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(150) NOT NULL,
    variant     VARCHAR(100) DEFAULT NULL,
    price       DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    qty         INT UNSIGNED NOT NULL DEFAULT 1,
    line_total  DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id),
    KEY idx_order_items_order (order_id),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Seed users (password for both accounts: password123)
-- ----------------------------------------------------------------------------
INSERT INTO users (name, email, password_hash, role) VALUES
('anas Admin',      'anas@gmail.com', '$2y$10$nVVmTiegN6ZvCmyrnygxnOnAvuSR9HkuJS1W8svFhGoYat0n9l.nu', 'admin'),
('Customer User',   'customer@example.com',  '$2y$10$W40nhSFTHfZVBKM5uXRKm.CFEytFcBdtyvIjSgskFKJh5eMJqblZm', 'customer');

-- ----------------------------------------------------------------------------
-- Seed products (matches the frontend catalog)
-- ----------------------------------------------------------------------------
INSERT INTO products (name, brand, category, sku, base_price, stock, warranty, delivery, description, specs, image) VALUES
('MacBook Air 15" (M3)', 'Apple', 'macbooks', 'ITH-MBA15-M3', 114900.00, 8, '1-Year Apple Limited Warranty', 'Free Express Delivery in 2–4 Business Days',
 'Slim aluminum laptop built for everyday speed, portability, and long battery life.',
 '{"Processor":"Apple M3 chip (8-core CPU, 10-core GPU)","Display":"15.3-inch Liquid Retina display (2880 x 1864)","Battery":"Up to 18 hours wireless web / movie playback","Connectivity":"MagSafe 3, two Thunderbolt / USB 4 ports, Wi-Fi 6E","Operating OS":"macOS","Weight":"1.51 kg (3.3 pounds)"}',
 '../../images/products/mac15.jpg'),

('iPhone 16 Pro', 'Apple', 'iphones', 'ITH-IP16P-128', 119900.00, 3, '1-Year Apple Limited Warranty', 'Free Express Delivery in 1–3 Business Days',
 'Titanium smartphone powered by A18 Pro with ProMotion OLED display and pro camera system.',
 '{"Processor":"Apple A18 Pro chip (6-core CPU, 6-core GPU)","Display":"6.3-inch Super Retina XDR with ProMotion (120Hz)","Camera":"48MP Fusion main + 48MP Ultra Wide + 12MP 5x Telephoto","Connectivity":"5G, Wi-Fi 7, USB-C (USB 3 up to 10Gb/s)","Operating OS":"iOS","Build":"Grade 5 Titanium frame with Ceramic Shield front"}',
 '../../images/products/iphone16.jpg'),

('ThinkPad X1 Carbon Gen 12', 'Lenovo', 'windows-laptops', 'ITH-TPX1-G12', 142000.00, 6, '1-Year Onsite Manufacturer Warranty', 'Free Delivery in 2–5 Business Days',
 'Ultralight business laptop featuring a 14-inch 2.8K OLED panel and responsive keyboard.',
 '{"Processor":"Intel Core Ultra 7 processor","Display":"14-inch 2.8K OLED anti-glare display","Battery":"57Wh fast-charge battery with USB-C charging","Connectivity":"2x Thunderbolt 4, 2x USB-A, HDMI 2.1, Wi-Fi 6E","Operating OS":"Windows 11 Pro","Weight":"1.09 kg starting weight"}',
 '../../images/products/thinkpad.jpg'),

('USB-C 100W GaN Fast Charger', 'iTech Essentials', 'accessories', 'ITH-GAN100W-BLK', 3499.00, 4, '1-Year Replacement Warranty', 'Free Delivery in 1–3 Business Days',
 'Compact Gallium Nitride power adapter for laptops, tablets, and phones with multi-port output.',
 '{"Output Power":"Up to 100W Power Delivery (PD 3.0)","Ports":"2x USB-C + 1x USB-A","Technology":"GaN thermal-efficient compact housing","Compatibility":"MacBook, Windows USB-C laptops, iPhone, iPad, Android","Protection":"Over-voltage, over-current, and short-circuit safeguards"}',
 '../../images/products/USB.jpg'),

('MacBook Pro 14" (M4)', 'Apple', 'macbooks', 'ITH-MBP14-M4', 169900.00, 5, '1-Year Apple Limited Warranty', 'Free Express Delivery in 2–4 Business Days',
 'Pro-grade 14-inch notebook with Liquid Retina XDR display, active cooling, and high-bandwidth ports.',
 '{"Processor":"Apple M4 chip (10-core CPU, 10-core GPU)","Display":"14.2-inch Liquid Retina XDR with ProMotion (120Hz)","Battery":"Up to 24 hours battery life","Connectivity":"3x Thunderbolt, HDMI, SDXC card slot, MagSafe 3","Operating OS":"macOS","Weight":"1.55 kg"}',
 '../../images/products/mac14.jpg'),

('ASUS Zenbook 14 OLED', 'ASUS', 'windows-laptops', 'ITH-ZB14-OLED', 89990.00, 9, '1-Year Manufacturer Warranty', 'Free Delivery in 2–5 Business Days',
 'Thin all-metal laptop with a vivid 120Hz OLED display and modern Intel Core Ultra efficiency.',
 '{"Processor":"Intel Core Ultra 5 processor","Display":"14-inch 120Hz OLED display","Battery":"75Wh long-life battery with USB-C fast charging","Connectivity":"Thunderbolt 4, USB-C, USB-A, HDMI 2.1, audio jack","Operating OS":"Windows 11 Home","Weight":"1.20 kg"}',
 '../../images/products/ASUS.jpg');

-- ----------------------------------------------------------------------------
-- Seed orders (sample customer history)
-- ----------------------------------------------------------------------------
INSERT INTO orders (order_code, user_id, customer_name, email, phone, address, city, state, pincode, payment_method, subtotal, total_amount, status) VALUES
('ITH-10042', 2, 'Customer User', 'customer@example.com', '9876543210', '12, MG Road, Bengaluru', 'Bengaluru', 'Karnataka', '560001', 'upi', 114900.00, 114900.00, 'Delivered'),
('ITH-10089', 2, 'Customer User', 'customer@example.com', '9876543210', '12, MG Road, Bengaluru', 'Bengaluru', 'Karnataka', '560001', 'cod', 3499.00, 3499.00, 'Shipped'),
('ITH-10091', 2, 'Customer User', 'customer@example.com', '9876543210', '12, MG Road, Bengaluru', 'Bengaluru', 'Karnataka', '560001', 'card_emi', 119900.00, 119900.00, 'Processing');

INSERT INTO order_items (order_id, product_id, product_name, variant, price, qty, line_total) VALUES
(1, 1, 'MacBook Air 15" (M3)', '8GB Unified Memory + 256GB SSD', 114900.00, 1, 114900.00),
(2, 4, 'USB-C 100W GaN Fast Charger', 'Adapter Only', 3499.00, 1, 3499.00),
(3, 2, 'iPhone 16 Pro', '8GB RAM + 128GB Storage', 119900.00, 1, 119900.00);
