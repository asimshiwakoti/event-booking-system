<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/../config/db.php";

// ✅ Define $tab here so it’s never undefined
$tab = $_GET['tab'] ?? "my_bookings";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>

/* ===== BODY ===== */
body {
    margin: 0;
    padding: 0;
    background: #F7F4FA; /* Light lavender */
    font-family: Arial, sans-serif;
}

/* ===== TOP BAR ===== */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 16px 40px;
    border-bottom: 2px solid #E0D9F1;
}

.topbar .welcome-text {
    font-size: 18px;
    color: #5A148A;
    font-weight: 600;
}

.topbar .logout-btn {
    background: #E74C3C;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    font-weight: 600;
}

/* ===== DASHBOARD CONTAINER ===== */
.dashboard-section {
    width: 90%;
    max-width: 1100px;
    margin: 30px auto;
}

/* ===== TITLE ===== */
.dashboard-title {
    font-size: 32px;
    font-weight: 700;
    color: #372C63;
    margin-bottom: 4px;
}

.dashboard-desc {
    font-size: 15px;
    color: #555;
    margin-bottom: 22px;
}

/* ===== TABS ===== */
.dashboard-tabs {
    display: flex;
    gap: 14px;
    margin-bottom: 24px;
}

.dashboard-tabs a {
    text-decoration: none;
    padding: 10px 18px;
    background: white;
    border-radius: 8px;
    color: #6A1B9A;
    font-weight: 600;
    border: 2px solid transparent;
    transition: 0.3s;
}

.dashboard-tabs a.active {
    background: #6A1B9A;
    color: white;
    border-color: #6A1B9A;
}

.dashboard-tabs a:hover:not(.active) {
    background: #D1C4E9;
    color: #4A0F7A;
}

</style>
</head>
<body>

<div class="topbar">
    <div class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</div>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<div class="dashboard-section">

    <div class="dashboard-title">My Dashboard</div>
    <div class="dashboard-desc">Manage your event bookings and profile</div>

  <div class="dashboard-tabs">
    <a href="dashboard.php?tab=my_bookings" class="<?php if ($tab=='my_bookings') echo 'active'; ?>">My Bookings</a>
    <a href="dashboard.php?tab=new_booking" class="<?php if ($tab=='new_booking') echo 'active'; ?>">New Booking</a>
    <a href="dashboard.php?tab=profile" class="<?php if ($tab=='profile') echo 'active'; ?>">Profile</a>
</div>

<?php
    if ($tab == "my_bookings") {
        include __DIR__ . "/my_bookings.php";
    } elseif ($tab == "new_booking") {
        include __DIR__ . "/new_booking.php";
    } elseif ($tab == "profile") {
        include __DIR__ . "/profile.php";
    } elseif ($tab == "view_booking") {
        include __DIR__ . "/view_booking.php";
    } else {
        echo '<p style="color:#444; padding:20px;">Section not found.</p>';
    }
?>


    

</div>

</body>
</html>
