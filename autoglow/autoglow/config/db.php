<?php
$host = 'localhost';
$db   = 'autoglow_db';
$user = 'root';     // Default XAMPP MySQL user
$pass = '';         // Default XAMPP MySQL password (empty)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

// Paystack API Keys (Replace with your live/test keys from dashboard.paystack.com)
define('PAYSTACK_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY_HERE');
define('PAYSTACK_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY_HERE');
define('PAYSTACK_CURRENCY', 'GHS');
?>
