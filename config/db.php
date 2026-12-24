<?php
$host = 'localhost';
$user = 'eventora';
$pass = 'eventora123';   // local development only
$db   = 'event_booking';

$conn = null;

try {
    $conn = new mysqli($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    error_log('DB connection failed: ' . $e->getMessage());
}

define('DB_CONNECTION_FAILED', $conn === null);
