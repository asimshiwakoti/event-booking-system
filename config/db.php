<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'eventora';
$pass = getenv('DB_PASSWORD') ?: 'eventora123'; // local development fallback
$db   = getenv('DB_NAME') ?: 'event_booking';

$conn = null;

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('DB connection failed: ' . $e->getMessage());
}

define('DB_CONNECTION_FAILED', $conn === null);
