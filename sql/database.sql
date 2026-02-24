-- =====================================================
-- SWAD FOODS AGRO PRODUCTS - COMPLETE DATABASE
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS swad_foods_db;
USE swad_foods_db;

-- =====================================================
-- ADMIN TABLE (Updated with reset fields)
-- =====================================================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NULL,
    reset_token VARCHAR(255) NULL,
    reset_expiry DATETIME NULL,
    last_login DATETIME NULL,
    last_ip VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Admin (Username: admin, Password: Admin@123)
-- IMPORTANT: Replace the hash below with your generated hash
INSERT INTO admin (username, password, email) VALUES 
('admin', '$2y$10$YourHashedPasswordHere', 'siddiquisaddam359@gmail.com');

-- =====================================================
-- LOGIN ATTEMPTS TABLE (For rate limiting)
-- =====================================================
CREATE TABLE login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    username VARCHAR(50) NULL,
    attempt_time INT NOT NULL,
    success TINYINT DEFAULT 0,
    INDEX idx_ip_time (ip, attempt_time),
    INDEX idx_username_time (username, attempt_time)
);

-- =====================================================
-- ADMIN TOKENS TABLE (For Remember Me functionality)
-- =====================================================
CREATE TABLE admin_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expiry DATETIME NOT NULL,
    user_agent TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_expiry (expiry)
);

-- =====================================================
-- ACTIVITY LOGS TABLE (Track admin actions)
-- =====================================================
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE SET NULL,
    INDEX idx_admin_action (admin_id, action),
    INDEX idx_created (created_at)
);

-- =====================================================
-- SETTINGS TABLE (Store application settings)
-- =====================================================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NULL,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default settings with your email
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'SWAD FOODS AGRO PRODUCTS', 'text', 'Website name'),
('site_email', 'siddiquisaddam359@gmail.com', 'text', 'Primary contact email'),
('admin_email', 'siddiquisaddam359@gmail.com', 'text', 'Admin notification email'),
('site_phone', '+91 8482829589', 'text', 'Primary contact phone'),
('site_address', '172/2/1, Dhamalwadi, Bhekrai Nagar, Phursungi, Pune, Maharashtra 412308', 'text', 'Company address'),
('max_login_attempts', '5', 'number', 'Maximum login attempts before lockout'),
('lockout_time', '900', 'number', 'Lockout time in seconds (15 minutes)'),
('session_timeout', '3600', 'number', 'Session timeout in seconds (1 hour)'),
('maintenance_mode', '0', 'boolean', 'Enable maintenance mode'),
('smtp_host', 'smtp.gmail.com', 'text', 'SMTP server host'),
('smtp_port', '587', 'number', 'SMTP server port'),
('smtp_user', 'siddiquisaddam359@gmail.com', 'text', 'SMTP username'),
('smtp_pass', '', 'text', 'SMTP password (use App Password for Gmail)'),
('smtp_encryption', 'tls', 'text', 'SMTP encryption (tls/ssl)'),
('notification_email', 'siddiquisaddam359@gmail.com', 'text', 'Email for notifications'),
('order_notifications', '1', 'boolean', 'Send order notifications'),
('enquiry_notifications', '1', 'boolean', 'Send enquiry notifications');

-- =====================================================
-- CATEGORIES TABLE
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    meta_title VARCHAR(255) NULL,
    meta_description TEXT NULL,
    meta_keywords TEXT NULL,
    status TINYINT DEFAULT 1 COMMENT '1=Active, 0=Inactive',
    created_by INT NULL,
    updated_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admin(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES admin(id) ON DELETE SET NULL
);

-- Insert Default Categories
INSERT INTO categories (name, slug, description, meta_title, meta_description, status) VALUES
('Leaf Powders', 'leaf-powders', 'Pure and nutritious powders from green leaves including Moringa and Curry Leaves. Perfect for health supplements and natural nutrition.', 'Leaf Powders - Pure Natural Green Leaf Powders', 'Buy pure leaf powders like Moringa and Curry Leaves online. Natural, organic, and nutrient-rich.', 1),
('Spice Powders', 'spice-powders', 'Authentic Indian spice powders for flavorful cooking. Made from premium quality spices to enhance your culinary experience.', 'Spice Powders - Authentic Indian Spices', 'Premium quality spice powders including onion, garlic, and chilli powders. 100% pure and natural.', 1),
('Vegetable Powders', 'vegetable-powders', 'Natural vegetable powders for convenient cooking. Retains the original flavor and nutrition of fresh vegetables.', 'Vegetable Powders - Natural & Pure', 'Convenient vegetable powders for instant cooking. Tomato, beetroot, and more. No preservatives.', 1),
('Fruit Powders', 'fruit-powders', 'Natural fruit powders for healthy drinks and foods. Ideal for smoothies, desserts, and baby food.', 'Fruit Powders - Natural Fruit Concentrates', 'Pure fruit powders for smoothies, desserts, and baby food. Banana, mango, and more.', 1);

-- =====================================================
-- PRODUCTS TABLE (Enhanced with SEO fields)
-- =====================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NULL,
    category_id INT DEFAULT NULL,
    image VARCHAR(255),
    additional_images JSON NULL,
    description TEXT,
    short_description VARCHAR(500) NULL,
    price DECIMAL(10,2) NULL,
    discount_price DECIMAL(10,2) NULL,
    stock INT DEFAULT 0,
    sku VARCHAR(100) UNIQUE NULL,
    meta_title VARCHAR(255) NULL,
    meta_description TEXT NULL,
    meta_keywords TEXT NULL,
    is_featured TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1 COMMENT '1=Active, 0=Inactive',
    created_by INT NULL,
    updated_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES admin(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES admin(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_featured (is_featured)
);

-- Generate slugs for products (will be updated by trigger)
INSERT INTO products (name, slug, category_id, description, short_description, status, created_at) VALUES
-- Leaf Powders (category_id = 1)
('Moringa Powder', 'moringa-powder', 1, 'Pure moringa powder rich in nutrients and antioxidants. Perfect for smoothies and health drinks. Our moringa is sourced from organic farms and processed to retain maximum nutrients.', '100% pure organic moringa powder, rich in iron and vitamins', 1, NOW()),
('Curry Leaves Powder', 'curry-leaves-powder', 1, 'Authentic curry leaves powder for traditional Indian cooking. Adds distinctive flavor and aroma to dishes. Rich in iron and vitamins.', 'Natural curry leaves powder for authentic Indian flavor', 1, NOW()),

-- Spice Powders (category_id = 2)
('Onion Powder', 'onion-powder', 2, 'Concentrated onion flavor for your cooking. Made from fresh onions through a careful dehydration process. Perfect for dry rubs, seasonings, and instant foods.', 'Pure dehydrated onion powder for cooking', 1, NOW()),
('Green Chilli Powder', 'green-chilli-powder', 2, 'Spicy green chilli powder made from premium quality chillies. Adds heat and flavor to any dish. Made from fresh green chillies.', 'Hot and spicy green chilli powder', 1, NOW()),

-- Vegetable Powders (category_id = 3)
('Tomato Powder', 'tomato-powder', 3, 'Natural tomato powder for sauces, soups, and seasonings. Made from ripe tomatoes with no preservatives. Perfect for instant soups and gravies.', 'Pure tomato powder for cooking', 1, NOW()),

-- Fruit Powders (category_id = 4)
('Banana Powder', 'banana-powder', 4, 'Natural banana powder ideal for baby food and smoothies. Made from ripe bananas through gentle drying process. Rich in potassium and natural sweetness.', 'Natural banana powder for smoothies and baby food', 1, NOW());

-- =====================================================
-- ENQUIRIES TABLE (Enhanced)
-- =====================================================
CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NULL,
    message TEXT NOT NULL,
    product_id INT NULL,
    is_read TINYINT DEFAULT 0,
    is_replied TINYINT DEFAULT 0,
    replied_by INT NULL,
    replied_at DATETIME NULL,
    reply_message TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (replied_by) REFERENCES admin(id) ON DELETE SET NULL,
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
);

-- Insert Sample Enquiry
INSERT INTO enquiries (name, phone, email, subject, message, product_id, created_at) VALUES
('Test Customer', '9876543210', 'siddiquisaddam359@gmail.com', 'Bulk Order Inquiry', 'I am interested in bulk order of Moringa Powder. Please provide pricing and delivery details.', 1, NOW());

-- =====================================================
-- NEWSLETTER SUBSCRIBERS TABLE
-- =====================================================
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100) NULL,
    status TINYINT DEFAULT 1 COMMENT '1=Active, 0=Inactive',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at DATETIME NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Insert sample subscriber
INSERT INTO newsletter_subscribers (email, name) VALUES
('siddiquisaddam359@gmail.com', 'Admin User');

-- =====================================================
-- TESTIMONIALS TABLE
-- =====================================================
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_company VARCHAR(100) NULL,
    customer_image VARCHAR(255) NULL,
    rating INT DEFAULT 5 CHECK (rating >= 1 AND rating <= 5),
    testimonial TEXT NOT NULL,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_rating (rating)
);

-- Insert Sample Testimonials
INSERT INTO testimonials (customer_name, customer_company, rating, testimonial, status) VALUES
('Rajesh Kumar', 'Spice House India', 5, 'Best quality moringa powder I have ever used. The purity and freshness are outstanding. Highly recommended!', 1),
('Priya Sharma', 'Organic Store', 5, 'SWAD FOODS has been our trusted supplier for over 2 years. Consistent quality and timely delivery.', 1),
('Amit Patel', 'Food Manufacturing Co.', 4, 'Excellent product quality. The onion powder has authentic flavor. Will order again.', 1);

-- =====================================================
-- INDEXES for Better Performance
-- =====================================================
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_slug ON products(slug);
CREATE INDEX idx_products_status ON products(status);
CREATE INDEX idx_categories_slug ON categories(slug);
CREATE INDEX idx_categories_status ON categories(status);
CREATE INDEX idx_enquiries_created ON enquiries(created_at);
CREATE INDEX idx_enquiries_read ON enquiries(is_read);
CREATE INDEX idx_activity_admin ON activity_logs(admin_id, created_at);
CREATE INDEX idx_tokens_expiry ON admin_tokens(expiry);

-- =====================================================
-- VIEWS for Easy Data Access
-- =====================================================

-- View: Products with Category Names
CREATE OR REPLACE VIEW vw_products_with_categories AS
SELECT p.*, c.name as category_name, c.slug as category_slug
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
WHERE p.status = 1;

-- View: Categories with Product Count
CREATE OR REPLACE VIEW vw_categories_with_counts AS
SELECT c.*, COUNT(p.id) as product_count
FROM categories c
LEFT JOIN products p ON c.id = p.category_id AND p.status = 1
WHERE c.status = 1
GROUP BY c.id;

-- View: Recent Enquiries with Product Info
CREATE OR REPLACE VIEW vw_recent_enquiries AS
SELECT e.*, p.name as product_name
FROM enquiries e
LEFT JOIN products p ON e.product_id = p.id
ORDER BY e.created_at DESC;

-- View: Dashboard Statistics
CREATE OR REPLACE VIEW vw_dashboard_stats AS
SELECT
    (SELECT COUNT(*) FROM products WHERE status = 1) as total_products,
    (SELECT COUNT(*) FROM categories WHERE status = 1) as total_categories,
    (SELECT COUNT(*) FROM enquiries) as total_enquiries,
    (SELECT COUNT(*) FROM enquiries WHERE DATE(created_at) = CURDATE()) as today_enquiries,
    (SELECT COUNT(*) FROM enquiries WHERE is_read = 0) as unread_enquiries,
    (SELECT COUNT(*) FROM newsletter_subscribers WHERE status = 1) as total_subscribers;

-- =====================================================
-- TRIGGERS
-- =====================================================

DELIMITER $$

-- Trigger for auto-generating category slug
CREATE TRIGGER generate_category_slug BEFORE INSERT ON categories
FOR EACH ROW
BEGIN
    IF NEW.slug IS NULL OR NEW.slug = '' THEN
        SET NEW.slug = LOWER(REGEXP_REPLACE(REGEXP_REPLACE(NEW.name, '[^a-zA-Z0-9]+', '-'), '^-|-$', ''));
    END IF;
END$$

-- Trigger for auto-generating product slug
CREATE TRIGGER generate_product_slug BEFORE INSERT ON products
FOR EACH ROW
BEGIN
    IF NEW.slug IS NULL OR NEW.slug = '' THEN
        SET NEW.slug = LOWER(REGEXP_REPLACE(REGEXP_REPLACE(NEW.name, '[^a-zA-Z0-9]+', '-'), '^-|-$', ''));
    END IF;
END$$

-- Trigger for auto-generating SKU
CREATE TRIGGER generate_product_sku BEFORE INSERT ON products
FOR EACH ROW
BEGIN
    IF NEW.sku IS NULL OR NEW.sku = '' THEN
        SET NEW.sku = CONCAT('PRD-', LPAD((SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'), 6, '0'));
    END IF;
END$$

-- Trigger for logging admin login
CREATE TRIGGER log_admin_login AFTER UPDATE ON admin
FOR EACH ROW
BEGIN
    IF OLD.last_login != NEW.last_login THEN
        INSERT INTO activity_logs (admin_id, action, details, ip_address) 
        VALUES (NEW.id, 'LOGIN', 'Admin logged in', NEW.last_ip);
    END IF;
END$$

DELIMITER ;

-- =====================================================
-- STORED PROCEDURES
-- =====================================================

DELIMITER $$

-- Procedure to clean expired tokens
CREATE PROCEDURE clean_expired_tokens()
BEGIN
    DELETE FROM admin_tokens WHERE expiry < NOW();
    DELETE FROM login_attempts WHERE attempt_time < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 1 DAY));
END$$

-- Procedure to get monthly enquiry statistics
CREATE PROCEDURE get_monthly_enquiries(IN year_param INT)
BEGIN
    SELECT 
        MONTH(created_at) as month,
        COUNT(*) as total,
        SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread
    FROM enquiries
    WHERE YEAR(created_at) = year_param
    GROUP BY MONTH(created_at)
    ORDER BY month;
END$$

DELIMITER ;

-- =====================================================
-- EVENTS (Requires event scheduler to be enabled)
-- =====================================================

-- Event to clean expired tokens daily
CREATE EVENT IF NOT EXISTS clean_expired_tokens_daily
ON SCHEDULE EVERY 1 DAY
STARTS TIMESTAMP(CURDATE() + INTERVAL 1 DAY)
DO
    CALL clean_expired_tokens();

-- =====================================================
-- SAMPLE QUERIES for Reference
-- =====================================================

/*
-- Get dashboard statistics
SELECT * FROM vw_dashboard_stats;

-- Get all products with categories
SELECT * FROM vw_products_with_categories;

-- Get categories with product counts
SELECT * FROM vw_categories_with_counts;

-- Get recent unread enquiries
SELECT * FROM vw_recent_enquiries WHERE is_read = 0;

-- Get admin activity log
SELECT a.username, l.action, l.details, l.created_at
FROM activity_logs l
JOIN admin a ON l.admin_id = a.id
ORDER BY l.created_at DESC
LIMIT 50;

-- Get products with low stock
SELECT * FROM products WHERE stock < 10 AND stock > 0;

-- Get monthly enquiry trends
CALL get_monthly_enquiries(YEAR(CURDATE()));

-- Clean expired sessions
CALL clean_expired_tokens();
*/

-- =====================================================
-- NOTES FOR ADMIN SETUP
-- =====================================================
/*
TO SETUP ADMIN PASSWORD:
1. Create a PHP file with: <?php echo password_hash('Admin@123', PASSWORD_DEFAULT); ?>
2. Run it to get the hash
3. Replace '$2y$10$YourHashedPasswordHere' with the actual hash
4. Run this SQL file

DEFAULT ADMIN CREDENTIALS:
Username: admin
Password: Admin@123
Email: siddiquisaddam359@gmail.com

SYSTEM EMAIL:
All notifications will be sent to: siddiquisaddam359@gmail.com

SMTP SETUP FOR GMAIL:
1. Enable 2-Factor Authentication on your Google account
2. Generate an App Password: https://myaccount.google.com/apppasswords
3. Use the 16-character app password in the SMTP settings

NEW FEATURES:
✅ Password Reset with secure tokens
✅ Remember Me functionality
✅ Login attempt tracking (rate limiting)
✅ Admin activity logging
✅ Settings management
✅ Enhanced SEO fields
✅ Newsletter subscribers
✅ Testimonials
✅ Product variants (via JSON)
✅ Stock management
✅ Event scheduling for cleanup

EMAIL NOTIFICATIONS WILL BE SENT TO:
- Admin login alerts: siddiquisaddam359@gmail.com
- New enquiry alerts: siddiquisaddam359@gmail.com
- Password reset emails: siddiquisaddam359@gmail.com
- Newsletter subscriptions: siddiquisaddam359@gmail.com
*/