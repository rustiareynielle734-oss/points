<?php
$host = "localhost";
$db = "point_of_sale";
$user = "root";
$pass = "";

// Connect to MySQL server without selecting a database first
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If database does not exist, try to create it (handles mysqli_sql_exception from select_db)
$hasDb = true;
try {
    $hasDb = $conn->select_db($db);
} catch (mysqli_sql_exception $e) {
    $hasDb = false;
}

if (!$hasDb) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$conn->query($createDbSql)) {
        die("Unable to create database '$db': " . $conn->error);
    }

    if (!$conn->select_db($db)) {
        die("Cannot select database '$db' after creation: " . $conn->error);
    }
}

// Ensure tables exist for app functionality
$tableSql = [
    'admins' => "CREATE TABLE IF NOT EXISTS `admins` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'users' => "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` ENUM('admin','cashier') DEFAULT 'cashier',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'categories' => "CREATE TABLE IF NOT EXISTS `categories` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'inventory' => "CREATE TABLE IF NOT EXISTS `inventory` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `stock` INT(11) NOT NULL DEFAULT 0,
        `category` VARCHAR(100) NOT NULL,
        `image_path` VARCHAR(255) DEFAULT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'orders' => "CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `trans_no` VARCHAR(50) NOT NULL,
        `user` VARCHAR(100) NOT NULL,
        `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
        `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `completed_at` DATETIME DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'sales_history' => "CREATE TABLE IF NOT EXISTS `sales_history` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `transaction_no` VARCHAR(50) NOT NULL,
        `cashier` VARCHAR(100) NOT NULL,
        `time` DATETIME NOT NULL,
        `total` DECIMAL(10,2) NOT NULL,
        `status` VARCHAR(50) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'sales_items' => "CREATE TABLE IF NOT EXISTS `sales_items` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `transaction_no` VARCHAR(50) NOT NULL,
        `item_name` VARCHAR(255) NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `qty` INT(11) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'suppliers' => "CREATE TABLE IF NOT EXISTS `suppliers` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `company_name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) DEFAULT NULL,
        `phone` VARCHAR(50) DEFAULT NULL,
        `address` TEXT DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
];

foreach ($tableSql as $table => $sql) {
    if (!$conn->query($sql)) {
        die("Failed to create '$table' table: " . $conn->error);
    }
}

// Ensure default admin account exists
$defaultAdmin = 'admin';
$defaultPass = 'admin123';
$checkAdmin = $conn->prepare("SELECT id FROM admins WHERE username = ?");
$checkAdmin->bind_param('s', $defaultAdmin);
$checkAdmin->execute();
$checkAdmin->store_result();
if ($checkAdmin->num_rows === 0) {
    $hashed = password_hash($defaultPass, PASSWORD_DEFAULT);
    $insertAdmin = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $insertAdmin->bind_param('ss', $defaultAdmin, $hashed);
    $insertAdmin->execute();
    $insertAdmin->close();
}
$checkAdmin->close();
?>