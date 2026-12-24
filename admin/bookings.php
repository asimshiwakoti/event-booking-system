<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

// stats
$totalSql = "SELECT COUNT(*) FROM bookings";
$pendingSql = "SELECT COUNT(*) FROM bookings WHERE status = 'pending'";
$approvedSql = "SELECT COUNT(*) FROM bookings WHERE status = 'approved'";
$rejectedSql = "SELECT COUNT(*) FROM bookings WHERE status = 'rejected'";

$total = $conn->query($totalSql)->fetch_row()[0];
$pending = $conn->query($pendingSql)->fetch_row()[0];
$approved = $conn->query($approvedSql)->fetch_row()[0];
$rejected = $conn->query($rejectedSql)->fetch_row()[0];

// handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === "approve") {
        $conn->query("UPDATE bookings SET status='approved' WHERE booking_id = $id");
    } elseif ($action === "reject") {
        $conn->query("UPDATE bookings SET status='rejected' WHERE booking_id = $id");
    } elseif ($action === "delete") {
        $conn->query("DELETE FROM bookings WHERE booking_id = $id");
    }

    header("Location: bookings.php");
    exit;
}

// fetch booking details with user info
$sql = "SELECT b.*, u.full_name, u.email 
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.user_id
        ORDER BY b.created_at DESC";
$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-header">
    <h2>Booking Requests</h2>
</div>

<div class="stats-cards">
    <div class="stat-card">
        <p>Total Bookings</p>
        <h3><?php echo $total; ?></h3>
    </div>
    <div class="stat-card">
        <p>Pending Requests</p>
        <h3><?php echo $pending; ?></h3>
    </div>
    <div class="stat-card">
        <p>Approved</p>
        <h3><?php echo $approved; ?></h3>
    </div>
    <div class="stat-card">
        <p>Rejected</p>
        <h3><?php echo $rejected; ?></h3>
    </div>
</div>

<div class="bookings-table-wrapper">
    <table class="bookings-table">
        <thead>
            <tr>
               <th>Guests</th>
<th>Hall</th>
<th>Additional Services</th>
<th>Special Notes</th>
<th>Status</th>
<th>Actions</th>

            </tr>
        </thead>
        <tbody>
        <?php while ($row = $bookings->fetch_assoc()): ?>
            <tr>
                <td>
               <td><?php echo htmlspecialchars($row['guests']); ?></td>
<td><?php echo htmlspecialchars($row['hall']); ?></td>

<!-- Add these two lines: -->
<td><?php echo htmlspecialchars($row['additional_services']); ?></td>
<td><?php echo htmlspecialchars($row['special_notes']); ?></td>

<td>
    <span class="status-<?php echo $row['status']; ?>">
        <?php echo ucfirst($row['status']); ?>
    </span>
</td>

                <td class="action-btns">
                    <?php if ($row['status'] === 'pending'): ?>
                        <a class="btn-approve" href="bookings.php?action=approve&id=<?php echo $row['booking_id']; ?>">Approve</a>
                        <a class="btn-reject" href="bookings.php?action=reject&id=<?php echo $row['booking_id']; ?>">Reject</a>
                    <?php endif; ?>
                    <a class="btn-delete" href="bookings.php?action=delete&id=<?php echo $row['booking_id']; ?>"
                       onclick="return confirm('Delete this booking?')">🗑️</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<style>

/* ===== ADMIN BOOKINGS UI ===== */

.admin-header {
    margin: 20px 0;
}
.admin-header h2 {
    color: #372C63;
    font-size: 28px;
    font-weight: 700;
}

/* STAT CARD */
.stats-cards {
    display: flex;
    gap: 18px;
    margin-bottom: 30px;
}
.stat-card {
    background: #fff;
    border-radius: 10px;
    padding: 18px 22px;
    box-shadow: 0 3px 7px rgba(0,0,0,0.05);
    flex: 1;
}
.stat-card p {
    font-size: 14px;
    color: #555;
}
.stat-card h3 {
    font-size: 20px;
    font-weight: 700;
    color: #372C63;
}

/* TABLE */
.bookings-table-wrapper {
    overflow-x: auto;
}
.bookings-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
}
.bookings-table th,
.bookings-table td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}
.bookings-table th {
    background: #EDE7F6;
    color: #372C63;
    font-weight: 600;
}

/* STATUS TAGS */
.status-pending {
    background: #F3E5F5;
    color: #8E24AA;
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: 600;
}
.status-approved {
    background: #D9F6DD;
    color: #2A7F3E;
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: 600;
}
.status-rejected {
    background: #F8D7DA;
    color: #A12624;
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: 600;
}
.status-cancelled {
    background: #E0E0E0;
    color: #444;
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: 600;
}

/* ACTION BUTTONS */
.action-btns a {
    margin-right: 6px;
    text-decoration: none;
    font-size: 14px;
    padding: 8px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-approve {
    background: #F7D358;
    color: #372C63;
}
.btn-approve:hover {
    background: #E6C751;
}
.btn-reject {
    background: #E74C3C;
    color: white;
}
.btn-reject:hover {
    background: #C0392B;
}
.btn-delete {
    background: #BDBDBD;
    color: white;
}
.btn-delete:hover {
    background: #9E9E9E;
}

</style>
