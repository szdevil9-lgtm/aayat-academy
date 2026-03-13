<?php
// install.php (Database & Folder Auto-Setup)
require 'common/config.php';

// 1. Create Required Folders
$folders = [
    'uploads/banners', 'uploads/courses', 'uploads/pdfs', 
    'uploads/videos', 'uploads/profiles', 'uploads/qr'
];
foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
}

// 2. Create Database Tables
$sql_create_tables = "
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('pdf', 'video') NOT NULL,
    mrp DECIMAL(10,2) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    thumbnail VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    title VARCHAR(255) NOT NULL,
    FOREIGN KEY(course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pdfs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT,
    title VARCHAR(255),
    file VARCHAR(255),
    FOREIGN KEY(chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT,
    title VARCHAR(255),
    file VARCHAR(255),
    FOREIGN KEY(chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_percent INT NOT NULL,
    max_uses INT NOT NULL,
    used_count INT DEFAULT 0,
    expiry_date DATE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course_id INT,
    amount DECIMAL(10,2),
    txn_id VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_name VARCHAR(100) DEFAULT 'AAYAT ACADEMY',
    upi_id VARCHAR(100) DEFAULT 'admin@upi',
    upi_qr VARCHAR(255) DEFAULT NULL,
    support_email VARCHAR(100) DEFAULT 'support@aayatacademy.com',
    support_phone VARCHAR(20) DEFAULT '+910000000000',
    terms TEXT
);

CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL
);
";

try {
    // Execute table creation
    $pdo->exec($sql_create_tables);
    
    // 3. Insert Default Admin
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = 'aayatacademy'");
    $stmt->execute();
    if($stmt->rowCount() == 0) {
        $hash = password_hash('010101aayat', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admin (username, password) VALUES ('aayatacademy', ?)")->execute([$hash]);
    }
    
    // 4. Insert Default Settings
    $stmt = $pdo->prepare("SELECT id FROM settings");
    $stmt->execute();
    if($stmt->rowCount() == 0) {
        $pdo->exec("INSERT INTO settings (id, app_name) VALUES (1, 'AAYAT ACADEMY')");
    }

    echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>
            <h1 style='color:green;'>Installation Successful! 🎉</h1>
            <p>Database and folders are ready. You can delete this file now.</p>
            <a href='login.php' style='display:inline-block; padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Go to Login</a>
          </div>";
} catch (PDOException $e) {
    die("<h3 style='color:red;'>Installation Failed: " . $e->getMessage() . "</h3>");
}
?>
