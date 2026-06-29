<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS portfolio_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully\n";
} else {
    echo "Error creating database: " . $conn->error . "\n";
}

$conn->select_db("portfolio_db");

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS projects (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        tag VARCHAR(100),
        tag_color VARCHAR(50),
        image VARCHAR(255),
        desc_th TEXT,
        desc_en TEXT,
        learned VARCHAR(255),
        order_num INT(11) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS experiences (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(100),
        title_th VARCHAR(255),
        title_en VARCHAR(255),
        tag VARCHAR(100),
        tag_color VARCHAR(50) DEFAULT 'rb-blue',
        image VARCHAR(255),
        desc_th TEXT,
        desc_en TEXT,
        learned_th VARCHAR(255),
        learned_en VARCHAR(255),
        date_string VARCHAR(100),
        order_num INT(11) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS certificates (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title_th VARCHAR(255),
        title_en VARCHAR(255),
        image VARCHAR(255),
        desc_th TEXT,
        desc_en TEXT,
        learned VARCHAR(255),
        order_num INT(11) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully\n";
    } else {
        echo "Error creating table: " . $conn->error . "\n";
    }
}

// Insert admin user if not exists
$admin_user = 'admin';
$admin_pass = password_hash('123456', PASSWORD_DEFAULT);

$check = $conn->query("SELECT * FROM users WHERE username = '$admin_user'");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO users (username, password) VALUES ('$admin_user', '$admin_pass')");
    echo "Admin user created.\n";
}

$conn->close();
?>
