
<?php

require_once("../config/db.php");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = $_SESSION['user_id'];

/* FIXED QUERY */
$sql = "SELECT b.*, h.hall_name 
        FROM bookings b
        JOIN halls h ON b.hall_id = h.hall_id
        WHERE b.user_id = ?
        ORDER BY b.booking_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="panel">
<h2>My Bookings</h2>
<div class="table-wrap">

<table>
<tr>
    <th>#</th>
    <th>Event</th>
    <th>Date</th>
    <th>Time</th>
    <th>Guests</th>
    <th>Hall</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows > 0): ?>
<?php $i = 1; while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['event_type']) ?></td>
    <td><?= $row['event_date'] ?></td>
    <td><?= $row['event_time'] ?></td>
    <td><?= $row['guests'] ?></td>

    <!-- FIXED HALL DISPLAY -->
    <td><?= htmlspecialchars($row['hall_name']) ?></td>

    <td><?= ucfirst($row['status']) ?></td>
    <td>
        <a class="btn-view"
           href="dashboard.php?tab=view_booking&id=<?= $row['booking_id'] ?>">
           View
        </a>

        <?php if ($row['status'] == 'pending'): ?>
            | <form method="post" action="cancel_booking.php" style="display:inline" onsubmit="return confirm('Cancel this booking?')">
                <input type="hidden" name="id" value="<?= (int)$row['booking_id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Cancel</button>
              </form>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="8" align="center">No bookings found</td>
</tr>
<?php endif; ?>

</table>
</div>
</div>
