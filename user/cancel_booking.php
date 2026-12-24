<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// If user not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get booking ID to cancel
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php?tab=my_bookings");
    exit;
}

$booking_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

/**
 * LOGIC CHANGE: 
 * We add "AND status = 'pending'" to the WHERE clause.
 * This prevents the deletion if the admin has already changed the status to 'confirmed' or 'accepted'.
 */
$sql = "DELETE FROM bookings WHERE booking_id = ? AND user_id = ? AND status = 'pending'";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    
    // Optional: You could check if any row was actually deleted
    // if ($stmt->affected_rows === 0) {
    //     // This means it was either not their booking OR it wasn't pending
    // }
    
    $stmt->close();
}

// Redirect back to the user’s bookings tab
header("Location: dashboard.php?tab=my_bookings");
exit; 
?>
