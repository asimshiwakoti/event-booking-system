<?php
// Database connection
// Best-effort connection - if MySQL/mariadb is available and accessible, connects automatically
// If connection fails, $conn is set to null and DB_CONNECTION_FAILED is true
// The registration and login forms will still display correctly

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'event_booking';

$conn = null;
define('DB_CONNECTION_FAILED', true);

try {
    $link = new mysqli($host, $user, $pass, $db);
    if (!$link->connect_error) {
        $conn = $link;
        define('DB_CONNECTION_FAILED', false);
    }
} catch (mysqli_sql_exception $e) {
    // MySQL/mariadb not accessible - keep $conn as null and flag as true
}
?>