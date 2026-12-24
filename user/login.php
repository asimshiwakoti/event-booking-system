<?php
session_start();

// Only allow known destinations, never a raw URL from the form
$next = ($_POST["next"] ?? "") === "new_booking" ? "new_booking" : "";
$target = $next === "" ? "dashboard.php" : "dashboard.php?tab=new_booking";

if (isset($_SESSION['user_id'])) {
    header("Location: $target");
    exit;
}

require_once __DIR__ . "/../config/db.php";

$email = "";
$login_err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? ""); // register.php trims too

    if ($email === "" || $password === "") {
        $login_err = "Enter your email and password.";
    } elseif ($conn === null) {
        $login_err = "Database is unavailable. Please try again later.";
    } else {
        $stmt = $conn->prepare("SELECT user_id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($user_id, $full_name, $hash);

        if ($stmt->fetch() && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user_id;
            $_SESSION["user_name"] = $full_name;
            header("Location: $target");
            exit;
        }

        $login_err = "Invalid email or password.";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Eventora</title>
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

    /* Brand Header */
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 28px;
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

    /* Login Card */
    .login-card {
      width: 100%;
      max-width: 420px;
      background-color: var(--card-bg);
      border: 1px solid var(--border-gold);
      border-radius: 16px;
      padding: 36px 32px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
    }

    .card-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .card-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 30px;
      font-weight: 700;
      color: var(--gold);
      margin-bottom: 8px;
    }

    .card-header p {
      font-size: 14px;
      color: var(--text-muted);
    }

    .alert-error {
      margin-bottom: 18px;
      padding: 12px 14px;
      border-radius: 10px;
      background-color: rgba(248, 113, 113, 0.12);
      border: 1px solid rgba(248, 113, 113, 0.35);
      color: #fca5a5;
      font-size: 13px;
      text-align: center;
    }

    /* Form Controls */
    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-main);
      margin-bottom: 8px;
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
      padding: 12px 42px 12px 42px;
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

    /* Remember & Forgot Row */
    .form-options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin: 18px 0 24px;
      font-size: 13px;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--text-main);
      cursor: pointer;
    }

    .remember-me input[type="checkbox"] {
      accent-color: var(--gold);
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    .forgot-link {
      color: var(--gold);
      text-decoration: none;
      font-weight: 500;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    /* Primary Button */
    .btn-primary {
      width: 100%;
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

    /* Divider */
    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 24px 0 18px;
      color: var(--text-muted);
      font-size: 12px;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid var(--border-subtle);
    }

    .divider span {
      padding: 0 12px;
    }

    /* Social Buttons */
    .social-buttons {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 24px;
    }

    .btn-social {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px;
      background-color: var(--input-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 8px;
      color: var(--text-main);
      font-size: 14px;
      font-weight: 500;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: border-color 0.2s, background-color 0.2s;
    }

    .btn-social:hover {
      border-color: rgba(255, 255, 255, 0.2);
      background-color: #1c2841;
    }

    /* Footer */
    .card-footer {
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
  </style>
</head>
<body>

  <!-- Brand Logo -->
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

  <!-- Centered Login Card -->
  <main class="login-card">
    <div class="card-header">
      <h1>Welcome Back</h1>
      <p>Sign in to manage your bookings and events</p>
    </div>

    <?php if ($login_err !== ""): ?>
      <div class="alert-error"><?php echo htmlspecialchars($login_err); ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>">
      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 5L2 7" />
          </svg>
          <input type="email" id="email" name="email" placeholder="e.g. eleanor@example.com" value="<?php echo htmlspecialchars($email); ?>" required />
        </div>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
          </svg>
          <input type="password" id="password" name="password" placeholder="••••••••••••" required />
          <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Toggle password visibility">
            <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Options -->
      <div class="form-options">
        <label class="remember-me">
          <input type="checkbox" name="remember" />
          <span>Remember me</span>
        </label>
        <a href="#" class="forgot-link">Forgot Password?</a>
      </div>

      <!-- Submit -->
      <button type="submit" class="btn-primary">Sign In</button>
    </form>

    <!-- Social Login -->
    <div class="divider">
      <span>or sign in with</span>
    </div>

    <div class="social-buttons">
      <button type="button" class="btn-social">
        <svg width="16" height="16" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M23.52 12.27c0-.85-.08-1.68-.22-2.48H12v4.69h6.46a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.58-5.17 3.58-8.83z"/>
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.09A12 12 0 0 0 12 24z"/>
          <path fill="#FBBC05" d="M5.28 14.29a7.18 7.18 0 0 1 0-4.58V6.62H1.29a12 12 0 0 0 0 10.76l3.99-3.09z"/>
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.09c.95-2.85 3.6-4.96 6.72-4.96z"/>
        </svg>
        Google
      </button>
      <button type="button" class="btn-social">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
          <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
        </svg>
        Apple
      </button>
    </div>

    <!-- Sign Up Link -->
    <p class="card-footer">
      Don't have an account? <a href="register.php">Create Account</a>
      <span aria-hidden="true"> · </span>
      <a href="../admin/login.php">Admin Sign In</a>
    </p>
  </main>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  </script>

</body>
</html>
