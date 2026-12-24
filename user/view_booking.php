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

<style>
.view-booking-container {
    background: white;
    padding: 24px 32px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    margin-top: 18px;
    max-width: 800px;
}
.details-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}
.details-table th,
.details-table td {
    padding: 10px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
.details-table th {
    width: 160px;
    color: #6A1B9A;
    font-weight: 600;
}
.btn-back {
    display: inline-block;
    padding: 10px 18px;
    background: #DAA520;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
}
</style>
