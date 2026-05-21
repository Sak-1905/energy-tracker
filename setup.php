<?php
/**
 * Database Setup Script
 * Run this once to create the required tables in MySQL
 */

$host = 'localhost';
$dbname = 'energy_tracker';
$username = 'root';
$password = '';

try {
    // Connect to MySQL
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create users table
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Create energy_usage table
    $db->exec("
        CREATE TABLE IF NOT EXISTS energy_usage (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            date DATE NOT NULL,
            appliance VARCHAR(255) NOT NULL,
            energy DECIMAL(10, 2) NOT NULL,
            duration VARCHAR(100),
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            KEY idx_energy_user_id (user_id),
            KEY idx_energy_date (date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    echo "<h2>✅ Database Setup Successful!</h2>";
    echo "<p>Both tables have been created successfully:</p>";
    echo "<ul>";
    echo "<li><strong>users</strong> - Stores user account information</li>";
    echo "<li><strong>energy_usage</strong> - Stores energy consumption records</li>";
    echo "</ul>";
    echo "<p><a href='index.php'>Go back to home page</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>❌ Database Setup Failed</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>MySQL is running</li>";
    echo "<li>The 'energy_tracker' database exists in phpMyAdmin</li>";
    echo "<li>XAMPP is started (Apache and MySQL)</li>";
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Energy Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { padding: 40px; }
        h2 { margin-top: 20px; }
        a { color: #4CAF50; text-decoration: none; font-weight: 500; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
