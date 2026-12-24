<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . "/../config/db.php";

$full_name = $email = $phone = $password = $confirm_password = "";
$fullname_err = $email_err = $phone_err = $password_err = $confirm_err = "";
$registered = false;
$db_err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $db_err = "Invalid request. Refresh the page and try again.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && $conn === null) {
    $db_err = "Cannot connect to the database. Make sure MySQL is running and event_booking is imported.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty(trim($_POST["full_name"]))) {
        $fullname_err = "Enter your full name.";
    } else {
        $full_name = trim($_POST["full_name"]);
    }

    if (empty(trim($_POST["email"]))) {
        $email_err = "Enter your email.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format.";
    } else {
        $email = trim($_POST["email"]);
        $sql = "SELECT user_id FROM users WHERE email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $email_err = "Email already registered.";
            }
            $stmt->close();
        }
    }

    if (empty(trim($_POST["phone"]))) {
        $phone_err = "Enter your phone number.";
    } elseif (!preg_match('/^[0-9]{10}$/', trim($_POST["phone"]))) {
        $phone_err = "Only 10 digit number allowed.";
    } else {
        $phone = trim($_POST["phone"]);
    }

    if (empty(trim($_POST["password"]))) {
        $password_err = "Enter a password.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password must be at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
    }

    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_err = "Confirm your password.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if ($password != $confirm_password) {
            $confirm_err = "Passwords do not match.";
        }
    }

if (empty($fullname_err) && empty($email_err) && empty($phone_err) && empty($password_err) && empty($confirm_err)) {
        $sql = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)";
        try {
            $stmt = $conn->prepare($sql);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("ssss", $full_name, $email, $phone, $hashed_password);
            if ($stmt->execute()) {
                $registered = true;
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log('User registration failed: ' . $e->getMessage());
            if ($e->getCode() === 1062) {
                $email_err = "This email is already registered. Sign in instead.";
            } else {
                $db_err = "We could not create your account. Check that the database is set up, then try again.";
            }
        }
    }
    if ($conn !== null) {
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account — Eventora</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-navy: #0b1120;
      --bg-glow: #151e34;
      --card-bg: #121a2b;
      --input-bg: #172136;
      --border-subtle: rgba(255, 255, 255, 0.08);
      --border-gold: rgba(232, 200, 130, 0.25);
      --gold: #ecd08f;
      --gold-hover: #f5dda3;
      --text-main: #f3f4f6;
      --text-muted: #9ca3af;
      --text-dark: #111827;
      --error: #f87171;
      --success-bg: rgba(16, 185, 129, 0.14);
      --success-border: rgba(52, 211, 153, 0.35);
      --success-text: #6ee7b7;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: radial-gradient(circle at top center, var(--bg-glow) 0%, var(--bg-navy) 70%);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      text-decoration: none;
    }

    .brand svg {
      width: 30px;
      height: 30px;
      color: var(--gold);
    }

    .brand-name {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 0.4px;
    }

    .auth-card {
      width: 100%;
      max-width: 440px;
      background-color: var(--card-bg);
      border: 1px solid var(--border-gold);
      border-radius: 16px;
      padding: 34px 32px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
    }

    .card-header {
      text-align: center;
      margin-bottom: 24px;
    }

    .card-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--gold);
      margin-bottom: 6px;
    }

    .card-header p {
      font-size: 14px;
      color: var(--text-muted);
    }

    .alert-success {
      margin-bottom: 18px;
      padding: 12px 14px;
      border-radius: 10px;
      background-color: var(--success-bg);
      border: 1px solid var(--success-border);
      color: var(--success-text);
      font-size: 13px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-main);
      margin-bottom: 7px;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      width: 18px;
      height: 18px;
      color: var(--text-muted);
      pointer-events: none;
    }

    .input-wrapper input {
      width: 100%;
      padding: 11px 42px 11px 42px;
      background-color: var(--input-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 8px;
      color: var(--text-main);
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-wrapper input::placeholder {
      color: #6b7280;
    }

    .input-wrapper input:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(236, 208, 143, 0.12);
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      padding: 4px;
    }

    .toggle-password:hover {
      color: var(--gold);
    }

    .error-msg {
      display: block;
      margin-top: 6px;
      font-size: 12px;
      color: var(--error);
      min-height: 16px;
    }

    .btn-primary {
      width: 100%;
      margin-top: 8px;
      padding: 13px;
      background-color: var(--gold);
      color: var(--text-dark);
      font-size: 15px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.1s;
    }

    .btn-primary:hover {
      background-color: var(--gold-hover);
    }

    .btn-primary:active {
      transform: scale(0.99);
    }

    .card-footer {
      margin-top: 22px;
      text-align: center;
      font-size: 13px;
      color: var(--text-muted);
    }

    .card-footer a {
      color: var(--gold);
      text-decoration: none;
      font-weight: 500;
    }

    .card-footer a:hover {
      text-decoration: underline;
    }

    .signin-section {
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid var(--border-subtle);
    }

    .signin-heading {
      margin-bottom: 12px;
      color: var(--text-muted);
      font-size: 13px;
      text-align: center;
    }

    .signin-options {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }

    .signin-option {
      display: block;
      padding: 12px;
      border: 1px solid var(--border-gold);
      border-radius: 9px;
      color: var(--gold);
      text-align: center;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      transition: background-color 0.2s, border-color 0.2s;
    }

    .signin-option:hover {
      background: rgba(236, 208, 143, 0.08);
      border-color: var(--gold);
    }
  </style>
</head>
<body>

  <a href="../index.php" class="brand">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
      <circle cx="12" cy="12" r="3" />
      <path d="M12 2c2.5 3.5 2.5 7 0 10-2.5-3-2.5-6.5 0-10z" />
      <path d="M12 22c-2.5-3.5-2.5-7 0-10 2.5 3 2.5 6.5 0 10z" />
      <path d="M2 12c3.5-2.5 7-2.5 10 0-3 2.5-6.5 2.5-10 0z" />
      <path d="M22 12c-3.5 2.5-7 2.5-10 0 3-2.5 6.5-2.5 10 0z" />
    </svg>
    <span class="brand-name">Eventora</span>
  </a>

  <main class="auth-card">
    <div class="card-header">
      <h1>Create Account</h1>
      <p>Sign up to book venues, catering &amp; events</p>
    </div>

    <?php if ($db_err !== ""): ?>
      <div class="error-msg" style="text-align:center;margin-bottom:18px;"><?php echo htmlspecialchars($db_err); ?></div>
    <?php endif; ?>

    <?php if ($registered): ?>
      <div class="alert-success">
        Account created successfully! Redirecting to login...
      </div>
      <script>
        setTimeout(function () {
          window.location.href = "login.php";
        }, 2000);
      </script>
    <?php endif; ?>

    <form method="post" action="register.php" onsubmit="return validateRegister()">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
      <div class="form-group">
        <label for="reg_fullname">Full Name</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M20 21a8 8 0 0 0-16 0" />
            <circle cx="12" cy="7" r="4" />
          </svg>
          <input
            type="text"
            id="reg_fullname"
            name="full_name"
            placeholder="e.g. Eleanor Vance"
            value="<?php echo htmlspecialchars($full_name); ?>"
          />
        </div>
        <span class="error-msg" id="err_fullname"><?php echo htmlspecialchars($fullname_err); ?></span>
      </div>

      <div class="form-group">
        <label for="reg_email">Email Address</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 5L2 7" />
          </svg>
          <input
            type="email"
            id="reg_email"
            name="email"
            placeholder="e.g. eleanor@example.com"
            value="<?php echo htmlspecialchars($email); ?>"
          />
        </div>
        <span class="error-msg" id="err_email"><?php echo htmlspecialchars($email_err); ?></span>
      </div>

      <div class="form-group">
        <label for="reg_phone">Phone Number</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
          <input
            type="text"
            id="reg_phone"
            name="phone"
            maxlength="10"
            placeholder="10-digit number"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
            value="<?php echo htmlspecialchars($phone); ?>"
          />
        </div>
        <span class="error-msg" id="err_phone"><?php echo htmlspecialchars($phone_err); ?></span>
      </div>

      <div class="form-group">
        <label for="reg_password">Password</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
          </svg>
          <input
            type="password"
            id="reg_password"
            name="password"
            placeholder="At least 6 characters"
          />
          <button type="button" class="toggle-password" onclick="toggleField('reg_password')" aria-label="Toggle password visibility">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
        <span class="error-msg" id="err_password"><?php echo htmlspecialchars($password_err); ?></span>
      </div>

      <div class="form-group">
        <label for="reg_confirm">Confirm Password</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
          </svg>
          <input
            type="password"
            id="reg_confirm"
            name="confirm_password"
            placeholder="Re-enter password"
          />
          <button type="button" class="toggle-password" onclick="toggleField('reg_confirm')" aria-label="Toggle confirm password visibility">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
        <span class="error-msg" id="err_confirm"><?php echo htmlspecialchars($confirm_err); ?></span>
      </div>

      <button type="submit" class="btn-primary">Create Account</button>
    </form>

    <section class="signin-section" aria-labelledby="signin-heading">
      <h2 class="signin-heading" id="signin-heading">Already have an account? Sign in as</h2>
      <div class="signin-options">
        <a class="signin-option" href="login.php">User Sign In</a>
        <a class="signin-option" href="../admin/login.php">Admin Sign In</a>
      </div>
    </section>
  </main>

  <script>
    function toggleField(id) {
      const input = document.getElementById(id);
      input.type = input.type === "password" ? "text" : "password";
    }

    function validateRegister() {
      let valid = true;
      document.getElementById("err_fullname").textContent = "";
      document.getElementById("err_email").textContent = "";
      document.getElementById("err_phone").textContent = "";
      document.getElementById("err_password").textContent = "";
      document.getElementById("err_confirm").textContent = "";

      const fullname = document.getElementById("reg_fullname").value.trim();
      const email = document.getElementById("reg_email").value.trim();
      const phone = document.getElementById("reg_phone").value.trim();
      const password = document.getElementById("reg_password").value.trim();
      const confirm = document.getElementById("reg_confirm").value.trim();

      if (fullname === "") {
        document.getElementById("err_fullname").textContent = "Enter your full name.";
        valid = false;
      }
      if (email === "" || !email.includes("@")) {
        document.getElementById("err_email").textContent = "Enter a valid email.";
        valid = false;
      }
      if (!/^[0-9]{10}$/.test(phone)) {
        document.getElementById("err_phone").textContent = "Enter valid 10 digit number.";
        valid = false;
      }
      if (password.length < 6) {
        document.getElementById("err_password").textContent = "Password must be at least 6 characters.";
        valid = false;
      }
      if (confirm !== password) {
        document.getElementById("err_confirm").textContent = "Passwords do not match.";
        valid = false;
      }
      return valid;
    }
  </script>
</body>
</html>
