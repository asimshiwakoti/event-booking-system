<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventora — Event Booking</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-content">

        <!-- Logo & Brand -->
        <div class="brand">
            <h2 class="logo-text">Eventora</h2>
        </div>

        <!-- Navigation Links -->
        <ul class="nav-links">
    <li><a href="index.php#hero">Home</a></li>
    <li><a href="index.php#services">Services</a></li>
    <li><a href="index.php#testimonials">Testimonials</a></li>
    <li><a href="index.php#map">Map</a></li>
    <li><a href="index.php#contact">Contact</a></li>
</ul>

        <!-- Sign In Dropdown -->
        <div class="dropdown">
            <button class="btn-signin">Sign In ▾</button>
            <div class="dropdown-content">
                <a href="admin/login.php">Admin Login</a>
                <a href="user/login.php">User Login</a>
            </div>
        </div>

        <!-- Sign Up Button -->
        <a href="user/register.php" class="btn-signup">Sign Up</a>

    </div>
</nav>
