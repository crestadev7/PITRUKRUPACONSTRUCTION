<?php
// Database configuration - Using MySQL
$db_host = 'localhost';
$db_user = 'root'; // Change if your MySQL user is different
$db_pass = '';
$db_name = 'construction_website'; // Use this as your database name in phpMyAdmin

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Create sections table if not exists
$sql = "CREATE TABLE IF NOT EXISTS sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    slug VARCHAR(255) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($sql);

// Create media table if not exists
$sql = "CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_id INT,
    title VARCHAR(255),
    description TEXT,
    filename VARCHAR(255) NOT NULL,
    type VARCHAR(10) NOT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($sql);
// Create admins table if not exists
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($sql);

// Insert default admin if not exists (run only if table is empty)
$default_admin = 'admin';
$default_pass = password_hash('admin123', PASSWORD_DEFAULT);
$check = $conn->query("SELECT COUNT(*) as cnt FROM admins");
if ($check && ($row = $check->fetch_assoc()) && $row['cnt'] == 0) {
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param('ss', $default_admin, $default_pass);
    $stmt->execute();
    $stmt->close();
}
?>
