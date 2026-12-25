<?php
// Database connection settings for local XAMPP.
$host = '127.0.0.1';
$dbname = 'tazhib_db';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is usually empty.
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Keep detailed database errors out of the public page.
    http_response_code(500);
    exit('Database connection failed. Check config.php and make sure MySQL is running.');
}
