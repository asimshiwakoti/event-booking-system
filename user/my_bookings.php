
<?php

require_once("../config/db.php");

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

<h2>My Bookings</h2>

<table border="1" width="100%" cellpadding="10">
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
            | <a href="cancel_booking.php?id=<?= $row['booking_id'] ?>"
                 onclick="return confirm('Cancel this booking?')">
                 Cancel
              </a>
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
```
