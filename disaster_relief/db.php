<?php
/**
 * Database Connection File
 * Connects to MySQL database using PDO
 */

$host = 'localhost';
$dbname = 'disaster_relief';
$username = 'root';      // Default XAMPP username
$password = '';          // Default XAMPP password (empty)

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set error mode to exception for better debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // If connection fails, show error and stop
    die("Database connection failed: " . $e->getMessage());
}
?>
