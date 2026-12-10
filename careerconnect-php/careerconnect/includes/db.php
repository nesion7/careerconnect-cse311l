<?php
// Database connection
$host = 'localhost';
$db   = 'careerconnect';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('<div style="font-family:sans-serif;padding:40px;color:#dc2626;background:#fee2e2;border-radius:8px;margin:40px auto;max-width:600px">
        <h2>Database Connection Failed</h2>
        <p>Make sure XAMPP MySQL is running and the <strong>careerconnect</strong> database is imported.</p>
        <p style="font-size:.85rem;color:#991b1b">' . htmlspecialchars($e->getMessage()) . '</p>
    </div>');
}
?>
