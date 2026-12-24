<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";
if ($conn === null) {
    http_response_code(503);
    exit('Database unavailable. Please try again later.');
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// ======================================================
// Handle booking changes only through CSRF-protected POST requests.
// ======================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid request token. Refresh and try again.');
    }
    $id = (int)$_POST['id'];
    $action = $_POST['action'];
    if ($id > 0 && in_array($action, ['approve', 'reject', 'delete'], true)) {
        if ($action === 'delete') {
            $stmt = $conn->prepare('DELETE FROM bookings WHERE booking_id = ?');
            $stmt->bind_param('i', $id);
        } else {
            $status = $action === 'approve' ? 'approved' : 'rejected';
            $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ? AND status = 'pending'");
            $stmt->bind_param('si', $status, $id);
        }
        $stmt->execute();
        $stmt->close();
    }
    header("Location: dashboard.php?tab=bookings");
    exit;
}



// ======================================================
// SAVE SETTINGS
// ======================================================
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['save_settings'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid request token. Refresh and try again.');
    }

    $admin_email = trim($_POST['admin_email'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        exit('Enter a valid admin email address.');
    }

    $stmt = $conn->prepare("
        UPDATE site_settings
        SET admin_email=?, contact_number=?
        WHERE id=1
    ");
    $stmt->bind_param("ss", $admin_email, $contact_number);
    $stmt->execute();

    header("Location: dashboard.php?tab=settings");
    exit;
}



// ======================================================
// ACTIVE TAB
// ======================================================
$tab = $_GET['tab'] ?? "bookings";



// ======================================================
// BOOKING STATS
// ======================================================
$totalBookings   = $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$pendingBookings = $conn->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetch_row()[0];
$approvedBookings= $conn->query("SELECT COUNT(*) FROM bookings WHERE status='approved'")->fetch_row()[0];
$rejectedBookings= $conn->query("SELECT COUNT(*) FROM bookings WHERE status='rejected'")->fetch_row()[0];



// ======================================================
// ANALYTICS DATA
// ======================================================
$weddings  = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Wedding'")->fetch_row()[0];
$corporate = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Corporate'")->fetch_row()[0];
$birthdays = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Birthday'")->fetch_row()[0];
$babyshower  = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Baby Shower'")->fetch_row()[0];
$engagement = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Engagement'")->fetch_row()[0];
$seminar = $conn->query("SELECT COUNT(*) FROM bookings WHERE event_type='Conference/Seminar'")->fetch_row()[0];


// ======================================================
// SETTINGS DATA
// ======================================================
$settingsRes = $conn->query("SELECT * FROM site_settings WHERE id=1");
$settings = $settingsRes->fetch_assoc() ?? [
    'hall_capacity' => '',
    'admin_email' => '',
    'contact_number' => ''
];


?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Eventora</title>
<link rel="stylesheet" href="../assets/css/style.css">

<style>

/* ===== TOPBAR ===== */
.admin-topbar{
display:flex;justify-content:space-between;align-items:center;
background:#6A1B9A;padding:14px 24px;color:#fff;font-weight:600
}
.logout-btn{
background:#E74C3C;padding:8px 14px;border-radius:6px;
text-decoration:none;color:#fff
}

/* ===== TABS ===== */
.admin-tabs{display:flex;gap:16px;margin-top:20px;border-bottom:2px solid #E0D9F1;padding-bottom:8px}
.admin-tabs a{ text-decoration:none;font-weight:600;color:#6A1B9A;padding:8px 12px;border-radius:6px }
.admin-tabs a.active{ background:#6A1B9A;color:#fff }

/* ===== STATS ===== */
.stats-cards{display:flex;gap:18px;margin-top:18px;flex-wrap:wrap}
.stat-card{background:#fff;padding:18px 22px;border-radius:12px;flex:1;box-shadow:0 3px 9px rgba(0,0,0,.06)}

/* ===== TABLE ===== */
.admin-table{width:100%;border-collapse:collapse;margin-top:16px;background:#fff}
.admin-table th,.admin-table td{padding:12px;border-bottom:1px solid #eee}
.admin-table th{background:#EDE7F6}

/* ===== STATUS ===== */
.status-pending{background:#F3E5F5;padding:6px 10px;border-radius:5px}
.status-approved{background:#D9F6DD;padding:6px 10px;border-radius:5px}
.status-rejected{background:#F8D7DA;padding:6px 10px;border-radius:5px}
.status-cancelled{background:#E0E0E0;padding:6px 10px;border-radius:5px}

</style>

</head>

<body>

<!-- TOPBAR -->

<div class="admin-topbar">
<div>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</div>
<a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="dashboard-wrapper">

<!-- TABS -->

<div class="admin-tabs">
<a href="?tab=bookings"  class="<?= $tab=='bookings'?'active':'' ?>">Bookings</a>
<a href="?tab=analytics" class="<?= $tab=='analytics'?'active':'' ?>">Analytics</a>
<a href="?tab=settings"  class="<?= $tab=='settings'?'active':'' ?>">Settings</a>
</div>

<!-- ========================================================= -->

<!-- BOOKINGS TAB -->

<!-- ========================================================= -->

<?php if($tab=="bookings"): ?>

<div class="stats-cards">
<div class="stat-card">Total Bookings <h3><?= $totalBookings ?></h3></div>
<div class="stat-card">Pending <h3><?= $pendingBookings ?></h3></div>
<div class="stat-card">Approved <h3><?= $approvedBookings ?></h3></div>
<div class="stat-card">Rejected <h3><?= $rejectedBookings ?></h3></div>
</div>

<table class="admin-table">
<thead>
<tr>
<th>Customer</th>
<th>Event</th>
<th>Date & Time</th>
<th>Guests</th>
<th>Hall</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php
$allBookings = $conn->query("
SELECT 
b.*, 
u.full_name,
u.email,
h.hall_name
FROM bookings b
LEFT JOIN users u ON b.user_id=u.user_id
LEFT JOIN halls h ON b.hall_id=h.hall_id
ORDER BY b.created_at DESC
");

while($row=$allBookings->fetch_assoc()):
?>

<tr>
<td>
<strong><?= htmlspecialchars($row['full_name']) ?></strong><br>
<?= htmlspecialchars($row['email']) ?>
</td>

<td><?= htmlspecialchars($row['event_type']) ?></td>

<td>
<?= htmlspecialchars($row['event_date']." ".$row['event_time']) ?>
</td>

<td><?= $row['guests'] ?></td>

<td><?= htmlspecialchars($row['hall_name']) ?></td>

<td>
<span class="status-<?= $row['status'] ?>">
<?= ucfirst($row['status']) ?>
</span>
</td>

<td>
<?php if($row['status']=="pending"): ?>
<form method="post" style="display:inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id" value="<?= (int)$row['booking_id'] ?>"><button name="action" value="approve">Approve</button></form>
<form method="post" style="display:inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id" value="<?= (int)$row['booking_id'] ?>"><button name="action" value="reject">Reject</button></form>
<?php endif; ?>

<form method="post" style="display:inline" onsubmit="return confirm('Delete this booking?')"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id" value="<?= (int)$row['booking_id'] ?>"><button name="action" value="delete">Delete</button></form>

</td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php endif; ?>

<!-- ========================================================= -->

<!-- ANALYTICS -->

<!-- ========================================================= -->

<?php if($tab=="analytics"): ?>

<h3>Analytics</h3>

<p>Total Bookings: <?= $totalBookings ?></p>
<p>Approval Rate:
<?= $totalBookings>0 ? round(($approvedBookings/$totalBookings)*100):0 ?>%
</p>

<p>Weddings: <?= $weddings ?></p>
<p>Corporate: <?= $corporate ?></p>
<p>Birthdays: <?= $birthdays ?></p>
<p>Baby Shower: <?= $babyshower ?></p>
<p>Engagement: <?= $engagement ?></p>
<p>Conference/Seminar: <?= $seminar ?></p>

<button onclick="window.print()">Download Report</button>

<?php endif; ?>

<!-- ========================================================= -->

<!-- SETTINGS -->

<!-- ========================================================= -->

<?php if($tab=="settings"): ?>

<h3>Site Settings</h3>

<form method="POST">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<input type="email" name="admin_email"
value="<?= htmlspecialchars($settings['admin_email']) ?>" required>

<input type="text" name="contact_number"
value="<?= htmlspecialchars($settings['contact_number']) ?>" required>

<button name="save_settings">Save</button>

</form>

<?php endif; ?>


</div>
</body>
</html>
