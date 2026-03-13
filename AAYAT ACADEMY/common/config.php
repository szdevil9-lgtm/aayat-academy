<?php
session_start();

// Database Credentials
define('DB_HOST', '127.0.0.1'); 
define('DB_USER', 'root'); 
define('DB_PASS', 'root'); // Yahan password 'root' set kar diya gaya hai
define('DB_NAME', 'aayat_academy');

try {
    // 1. Pehle MySQL Server se connect karo
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 2. Agar database nahi bana hai to automatically bana lo
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
    
    // 3. Database select karo
    $pdo->exec("USE `" . DB_NAME . "`");

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
