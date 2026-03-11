<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$db_name = "velocity_cycles";
$sql_db = "CREATE DATABASE IF NOT EXISTS $db_name";

if (mysqli_query($conn, $sql_db)) {
    print "Database is ready. <br>";
}

mysqli_select_db($conn, $db_name);

// 1. Table for FAQs
$sql_faqs = "CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL
)";
mysqli_query($conn, $sql_faqs);

// 2. Table for Products
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT
)";
mysqli_query($conn, $sql_products);

// 3. Table for Users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'customer'
)";
mysqli_query($conn, $sql_users);

// 4. Table for Contact Messages (New)
$sql_messages = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(50),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_messages);

// 5. Table for Cart
$sql_cart = "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql_cart);

// 6. Table for Orders
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    quantity INT DEFAULT 1,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_orders);

print "All tables are ready. <br>";

// Insert Initial FAQ data
$check_faq = mysqli_query($conn, "SELECT id FROM faqs LIMIT 1");
if (mysqli_num_rows($check_faq) == 0) {
    $insert_initial_faq = "INSERT INTO faqs (question, answer) VALUES 
    ('What are your hours?', 'We are open 24/7 for online orders.'),
    ('Do you offer delivery?', 'Yes, we deliver to all cities locally.'),
    ('How can I track my order?', 'You can check your order status from the user dashboard.')";
    mysqli_query($conn, $insert_initial_faq);
    print "FAQ data added. <br>";
}

// Insert Initial Products
$check_prod = mysqli_query($conn, "SELECT id FROM products LIMIT 1");
if (mysqli_num_rows($check_prod) == 0) {
    $insert_bikes = "INSERT INTO products (name, brand, price, image, description) VALUES 
    ('Hybrid Electric Bike', 'Bianchi', 999.00, 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=800', 'High quality hybrid electric bike for city tours.'),
    ('Parkwood Electric', 'Cannondale', 1200.00, 'https://images.unsplash.com/photo-1532298229144-0ee0557fb3c2?q=80&w=800', 'Power and comfort in one electric bike.'),
    ('Pro Bike Vortex', 'Specialized', 768.00, 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=800', 'Fast and light bike for professional riders.'),
    ('Mountain Warrior', 'Trek', 1550.00, 'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?q=80&w=800', 'Best choice for mountain roads and off-road.'),
    ('Desert Stormer', 'Scott', 850.00, 'https://images.unsplash.com/photo-1532298229144-0ee0557fb3c2?q=80&w=800', 'Built to handle sand and rough desert tracks.'),
    ('Neon Speedster', 'Giant', 1100.00, 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=800', 'Ultra light frame for maximum street speed.'),
    ('Classic Urban', 'Canyon', 540.00, 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=800', 'Elegant and simple design for daily commuting.')";    mysqli_query($conn, $insert_bikes);
    print "Products added. <br>";
}

// Create Admin User
$check_user = mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin' LIMIT 1");
if (mysqli_num_rows($check_user) == 0) {
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('admin', '$admin_pass', 'admin')");
    print "Admin user created. <br> User: admin <br> Pass: admin123 <br>";
}

print "<br> Setup Complete! Everything is ready.";
?>