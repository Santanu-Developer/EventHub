<?php
require_once __DIR__ . '/auth.php';

if (PHP_SAPI !== 'cli' && !defined('AUTH_BYPASS')) {
    require_login();
}

$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: 'Vector@159823';
$dbname = getenv('DB_NAME') ?: 'event';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>

