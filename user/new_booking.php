<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

$success_msg = "";
$error_msg = "";
// $max_guests = 500;

/* ===============================
   FETCH HALLS AND THEIR CAPACITIES
================================*/
$halls = [];
$res = $conn->query("SELECT hall_id, hall_name, capacity FROM halls ORDER BY hall_name");

while ($row = $res->fetch_assoc()) {
    $halls[] = $row;
}

/* ===============================
   HANDLE FORM SUBMIT
================================*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid request token. Refresh and try again.');
    }

    $event_type = trim($_POST["event_type"] ?? '');
    $hall_id    = (int)($_POST["hall_id"] ?? 0);
    $event_date = trim($_POST["event_date"] ?? '');
    $event_time = trim($_POST["event_time"] ?? '');
    $guests     = (int)($_POST["guests"] ?? 0);
    $additional_services = trim($_POST["additional_services"] ?? '');
    $special_notes = trim($_POST["special_notes"] ?? '');
    $special_request = "";

    if (!$event_type || !$hall_id || !$event_date || !$event_time || !$guests) {
        $error_msg = "Please fill in all required fields.";
    }
$today = date('Y-m-d');

if (empty($error_msg) && $event_date < $today) {
    $error_msg = "You cannot select a past date. Please choose a future date.";
}

$current_time = date('H:i');

if (empty($error_msg) && $event_date == $today && $event_time <= $current_time) {
    $error_msg = "Please select a future time.";
}
    /* ===============================
       CHECK HALL EXISTS
    ================================*/
    if (empty($error_msg)) {

        $checkHall = $conn->prepare(
            "SELECT capacity FROM halls WHERE hall_id = ?"
        );
        $checkHall->bind_param("i", $hall_id);
        $checkHall->execute();
        $checkHall->bind_result($hall_capacity);
        if (!$checkHall->fetch()) {
            $error_msg = "Invalid hall selected.";
        } elseif ($guests > (int)$hall_capacity) {
            $error_msg = "This hall can accommodate up to " . (int)$hall_capacity . " guests.";
        }
        $checkHall->close();
    }

    /* ===============================
       CHECK AVAILABILITY
    ================================*/
    if (empty($error_msg)) {

        $checkSQL = "
            SELECT booking_id
            FROM bookings
            WHERE hall_id = ?
            AND event_date = ?
            AND event_time = ?
            AND status IN ('pending', 'approved')
        ";

        $stmtCheck = $conn->prepare($checkSQL);
        $stmtCheck->bind_param("iss", $hall_id, $event_date, $event_time);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if ($resultCheck->num_rows > 0) {
            $error_msg = "Hall already booked for selected slot.";
        }

        $stmtCheck->close();
    }

    /* ===============================
       INSERT BOOKING
    ================================*/
    if (empty($error_msg)) {

        $insertSQL = "
        INSERT INTO bookings
        (user_id, hall_id, event_type, event_date, event_time,
         guests, additional_services, special_notes, special_request, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ";

        $stmt = $conn->prepare($insertSQL);

        $stmt->bind_param(
            "iisssisss",
            $_SESSION['user_id'],
            $hall_id,
            $event_type,
            $event_date,
            $event_time,
            $guests,
            $additional_services,
            $special_notes,
            $special_request
        );

        if ($stmt->execute()) {
            $success_msg = "Booking successful! Pending admin approval.";
        } else {
            $error_msg = "Error submitting booking.";
        }

        $stmt->close();
    }
}
?>

<!-- ===============================
     HTML FORM
================================-->

<div class="new-booking-container">

<?php if ($success_msg): ?>
    <div class="success-notif"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="error-notif"><?php echo $error_msg; ?></div>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label>Event Type *</label>
        <select name="event_type" required>
            <option value="">Select Event Type</option>
            <option>Wedding</option>
            <option>Birthday</option>
            <option>Corporate</option>
            <option>Baby Shower</option>
            <option>Engagement</option>
            <option>Conference/Seminar</option>
        </select>
    </div>

    <!-- ✅ FIXED HALL SELECT -->
    <div class="form-group">
        <label>Select Hall *</label>
        <select name="hall_id" required>
            <option value="">Select Hall</option>

            <?php foreach ($halls as $hall): ?>
                <option value="<?php echo $hall['hall_id']; ?>">
                    <?php echo htmlspecialchars($hall['hall_name']); ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-group">
        <label>Date *</label>
        <input type="date" name="event_date" min="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <div class="form-group">
        <label>Time *</label>
        <input type="time" name="event_time" id="event_time" required>
    </div>

    <!-- <div class="form-group">
        <label>Guests * (Max 500)</label>
        <input type="number" name="guests" min="1" max="500" required>
    </div> -->

    <div class="form-group">
        <label>Guests *</label>
        <input type="number" name="guests" min="1" required>
    </div>

    <div class="form-group">
        <label>Services</label>
        <input type="text" name="additional_services">
    </div>

    <div class="form-group">
        <label>Notes</label>
        <textarea name="special_notes"></textarea>
    </div>

    <button type="submit" class="btn-submit">
        Submit Booking
    </button>

</form>
</div>
<script>
document.querySelector('input[name="event_date"]').addEventListener('change', function () {
    let today = new Date().toISOString().split('T')[0];
    let timeInput = document.getElementById('event_time');

    if (this.value === today) {
        let now = new Date();
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');
        timeInput.min = hours + ":" + minutes;
    } else {
        timeInput.min = "00:00";
    }
});
</script>
