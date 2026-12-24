<?php
session_start();
if (!isset($_SESSION['user_id'])) {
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

// ✅ Define $tab here so it’s never undefined
$tab = $_GET['tab'] ?? "my_bookings";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard — Eventora</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/user.css">
</head>
<body>

<div class="topbar">
    <span class="brand-name">Eventora</span>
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
        echo '<p>Section not found.</p>';
    }
?>


    

</div>

</body>
</html>
