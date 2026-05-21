<?php
/**
 * Database Configuration and Connection File
 * TechTrends Ltd - Kigali City
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Standard XAMPP/WAMP default password is empty
define('DB_NAME', 'techtrends_db');

define('ADMIN_DEFAULT_USERNAME', 'admin');
define('ADMIN_DEFAULT_PASSWORD', 'Admin@TechTrends2026');
define('ADMIN_DEFAULT_EMAIL', 'admin@techtrends.com');

define('ADMIN_DEFAULT_PASSWORD_HASH', password_hash(ADMIN_DEFAULT_PASSWORD, PASSWORD_DEFAULT));

try {
    // 1. Connect to MySQL Server (without database selected first)
    $dsn_no_db = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn_no_db, DB_USER, DB_PASS, $options);
    
    // 2. Create database if it does not exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 3. Connect to the specific database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // 4. Create Tables if they don't exist
    
    // Create admins table
    $conn->exec("CREATE TABLE IF NOT EXISTS `admins` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // Create products table
    $conn->exec("CREATE TABLE IF NOT EXISTS `products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `category` VARCHAR(50) NOT NULL,
        `description` TEXT NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `image` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // Create contacts table
    $conn->exec("CREATE TABLE IF NOT EXISTS `contacts` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `subject` VARCHAR(150) NOT NULL,
        `message` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // 5. Seed default administrator if not already seeded
    $stmt = $conn->prepare("SELECT COUNT(*) FROM `admins` WHERE `username` = :username");
    $stmt->execute([':username' => ADMIN_DEFAULT_USERNAME]);
    $adminExists = $stmt->fetchColumn();
    
    if (!$adminExists) {
        $insert_stmt = $conn->prepare("INSERT INTO `admins` (`username`, `password`, `email`) VALUES (:username, :password, :email)");
        $insert_stmt->execute([
            ':username' => ADMIN_DEFAULT_USERNAME,
            ':password' => ADMIN_DEFAULT_PASSWORD_HASH,
            ':email'    => ADMIN_DEFAULT_EMAIL
        ]);
    }
    
} catch (PDOException $e) {
    // In production, log error and show friendly message. In development, show error.
    die("Database Connection failed: " . $e->getMessage());
}
?>
