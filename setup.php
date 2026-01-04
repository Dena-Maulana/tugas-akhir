<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS band_clothes_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    die("Error creating database: " . $conn->error);
}

$conn->select_db("band_clothes_db");

// Users Table
$users_table = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'buyer') DEFAULT 'buyer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($users_table) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    echo "Error creating 'users' table: " . $conn->error . "<br>";
}

// Products Table
$products_table = "CREATE TABLE IF NOT EXISTS products (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT(6) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($products_table) === TRUE) {
    echo "Table 'products' created successfully<br>";
} else {
    echo "Error creating 'products' table: " . $conn->error . "<br>";
}

// Orders Table
$orders_table = "CREATE TABLE IF NOT EXISTS orders (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED,
    product_id INT(6) UNSIGNED,
    quantity INT(6) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($orders_table) === TRUE) {
    echo "Table 'orders' created successfully<br>";
} else {
    echo "Error creating 'orders' table: " . $conn->error . "<br>";
}

// Insert Dummy Admin
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$check_admin = "SELECT * FROM users WHERE email='admin@band.com'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@band.com', '$admin_pass', 'admin')";
    if ($conn->query($sql) === TRUE) {
        echo "Dummy Admin created (email: admin@band.com, pass: admin123)<br>";
    } else {
        echo "Error creating admin: " . $conn->error . "<br>";
    }
}

// Insert Dummy Buyer
$check_buyer = "SELECT * FROM users WHERE email='buyer@band.com'";
$result_buyer = $conn->query($check_buyer);

if ($result_buyer->num_rows == 0) {
    $buyer_pass = password_hash('buyer123', PASSWORD_DEFAULT);
    $sql_buyer = "INSERT INTO users (name, email, password, role) VALUES ('Buyer Demo', 'buyer@band.com', '$buyer_pass', 'buyer')";
    if ($conn->query($sql_buyer) === TRUE) {
        echo "Dummy Buyer created (email: buyer@band.com, pass: buyer123)<br>";
    } else {
        echo "Error creating buyer: " . $conn->error . "<br>";
    }
}

// Insert Dummy Products
$check_products = "SELECT * FROM products";
$result = $conn->query($check_products);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO products (name, description, price, stock, image) VALUES 
    ('Metallica T-Shirt', 'Kaos band legendaris Metallica, bahan katun.', 150000, 50, 'metallica.jpg'),
    ('Nirvana Hoodie', 'Hoodie nyaman dengan logo Nirvana.', 250000, 30, 'nirvana.jpg'),
    ('Pink Floyd Poster', 'Poster album The Dark Side of the Moon.', 50000, 100, 'pinkfloyd.jpg')";

    if ($conn->query($sql) === TRUE) {
        echo "Dummy products inserted<br>";
    } else {
        echo "Error inserting products: " . $conn->error . "<br>";
    }
}

$conn->close();
echo "Setup finished.";
?>