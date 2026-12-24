<?php

require_once("../config/db.php");


// profile.php

// Session is already started in dashboard.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// HANDLE FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid request token. Refresh and try again.');
    }

    $new_name  = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);

    if (empty($new_name) || empty($new_email)) {
        $error_msg = "Name and Email cannot be empty.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } else {

        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssi", $new_name, $new_email, $new_phone, $user_id);

            if ($stmt->execute()) {
                $success_msg = "Profile updated successfully!";
                // Update session name too
                $_SESSION['user_name'] = $new_name;
            } else {
                $error_msg = "Error updating profile. Try again.";
            }

            $stmt->close();
        }
    }
}

// FETCH USER DATA
$sql = "SELECT full_name, email, phone FROM users WHERE user_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($full_name, $email, $phone);
    $stmt->fetch();
    $stmt->close();
}
?>

<div class="profile-card-container">

    <h2 class="section-title">My Profile</h2>

    <?php if ($success_msg): ?>
        <div class="success-notif"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="error-notif"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <!-- —————— PROFILE UPDATE FORM —————— -->
    <form method="POST" class="profile-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <!-- <div class="profile-photo">
            <img src="../assets/images/profile.png" alt="Profile Photo">
        </div> -->

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($full_name); ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
        </div>

        <button type="submit" name="update_profile" class="btn-submit">Update Profile</button>

    </form>
</div>

