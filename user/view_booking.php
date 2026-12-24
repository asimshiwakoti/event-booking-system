<?php
// NO session_start() here — dashboard.php already started it
// NO redirect to login — session is already checked

require_once __DIR__ . "/../config/db.php";

// Check booking ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p>Invalid booking selected.</p>";
    return;
}

$booking_id = intval($_GET['id']);
$user_id    = $_SESSION['user_id']; // session already exists

// Fetch booking
// $sql = "SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?";

$sql = " SELECT 
    b.booking_id,
    b.user_id,
    b.hall_id,
    b.event_type,
    b.event_date,
    b.event_time,
    b.guests,
    b.status,
    h.hall_name FROM bookings b LEFT JOIN halls h ON b.hall_id = h.hall_id WHERE b.booking_id = ? 
AND b.user_id = ? ";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    echo "<p>Booking not found or not authorized.</p>";
    return;
}
?>

<div class="view-booking-container">

    <h2 class="section-title">Booking Details</h2>

    <table class="details-table">
        <tr><th>Event Type:</th><td><?= htmlspecialchars($booking['event_type']) ?></td></tr>
        <tr><th>Hall:</th><td><?= htmlspecialchars($booking['hall_name']) ?></td></tr>
        <tr><th>Date:</th><td><?= htmlspecialchars($booking['event_date']) ?></td></tr>
        <tr><th>Time:</th><td><?= htmlspecialchars($booking['event_time']) ?></td></tr>
        <tr><th>Number of Guests:</th><td><?= htmlspecialchars($booking['guests']) ?></td></tr>
        <tr><th>Status:</th><td><?= htmlspecialchars(ucfirst($booking['status'])) ?></td></tr>
    </table>

    <div class="view-back-btn">
        <a href="dashboard.php?tab=my_bookings" class="btn-back">⬅ Back to My Bookings</a>
    </div>

</div>

