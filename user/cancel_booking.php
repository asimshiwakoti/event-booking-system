<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if ($conn === null) {
    http_response_code(503);
    exit('Database unavailable. Please try again later.');
}

// If user not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Cancellation changes data, so accept it only through a CSRF-protected POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')
    || empty($_POST['id'])) {
    header("Location: dashboard.php?tab=my_bookings");
    exit;
}

$booking_id = (int)$_POST['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM bookings WHERE booking_id = ? AND user_id = ? AND status = 'pending'";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    
    $stmt->close();
}

// Redirect back to the user’s bookings tab
header("Location: dashboard.php?tab=my_bookings");
exit; 
?>
