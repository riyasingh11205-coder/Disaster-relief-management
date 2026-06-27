<?php
require 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$stmt = $pdo->query("SELECT * FROM users"); // change table if needed
$data = $stmt->fetchAll();

echo "<pre>";
print_r($data);
echo "</pre>";
?>