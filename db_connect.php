<?php
// FOSS DATABASE CONNECTION FILE
$host = 'localhost';
$db   = 'fittrack_hub'; // Use the name you created in Step 1.2
$user = 'root';        // XAMPP default user
$pass = '';            // XAMPP default password

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Log error (for debugging) and show a friendly message
     error_log("Database connection error: " . $e->getMessage());
     die("Connection failed. Please check server status.");
}
?>