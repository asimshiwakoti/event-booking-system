<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$email_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($email)) {
        $email_err = "Enter email address.";
    }
    if (empty($password)) {
        $password_err = "Enter password.";
    }

    if ($conn === null) {
        $login_err = "Database is unavailable. Please try again later.";
    } elseif (empty($email_err) && empty($password_err)) {

        $sql = "SELECT admin_id, username, password FROM admins WHERE email = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $user, $hashed_password);
                $stmt->fetch();

                if (password_verify($password, $hashed_password)) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = $id;
                    $_SESSION['admin_username'] = $user;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $login_err = "Invalid email or password.";
                }
            } else {
                $login_err = "Invalid email or password.";
            }
            $stmt->close();
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — Eventora</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --navy: #0f0f0f;
      --bg: #1a1a1a;
      --card: #252525;
      --border: #3a3a3a;
      --gold: #b8860b;
      --gold-hover: #cc9900;
      --text: #e0e0e0;
      --muted: #7a7a7a;
      --error: #cc4444;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--navy);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 24px;
    }

    .auth-wrapper {
      width: 100%;
      max-width: 380px;
    }

    .auth-box {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 48px 36px 36px;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
      position: relative;
    }

    .auth-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--gold);
      border-radius: 12px 12px 0 0;
    }

    .brand {
      text-align: center;
      margin-bottom: 40px;
    }

    .brand svg {
      width: 40px;
      height: 40px;
      margin: 0 auto 12px;
      color: var(--gold);
    }

    .brand-name {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 0.3px;
    }

    .auth-title {
      text-align: center;
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .auth-sub {
      text-align: center;
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 24px;
    }

    .form-control {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 14px 16px 14px 44px;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s;
      margin-bottom: 20px;
    }

    .form-control:focus {
      border-color: var(--gold);
    }

    .form-control::placeholder {
      color: var(--muted);
    }

    .form-control.icon-email {
      padding-left: 44px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5'%3E%3Crect x='2' y='4' width='20' height='16' rx='2'/%3E%3Cpath d='m22 7-10 5L2 7' /%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: 12px center;
    }

    .form-control.icon-password {
      padding-left: 44px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5'%3E%3Crect x='3' y='11' width='18' height='11' rx='2'/%3E%3Cpath d='M7 11V7a5 5 0 0 1 10 0v4' /%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: 12px center;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--muted);
      cursor: pointer;
      font-size: 14px;
      padding: 4px;
    }

    .toggle-password:hover {
      color: var(--gold);
    }

    .error-msg {
      background: rgba(204, 68, 68, 0.1);
      border: 1px solid var(--error);
      color: var(--error);
      padding: 10px 14px;
      border-radius: 6px;
      font-size: 12px;
      margin-bottom: 20px;
      text-align: center;
      margin-top: -12px;
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 24px;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
    }

    .remember-me input {
      width: 16px;
      height: 16px;
      accent-color: var(--gold);
    }

    .forgot-link {
      color: var(--gold);
      text-decoration: none;
      font-weight: 500;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    .btn-login {
      width: 100%;
      background: var(--gold);
      border: none;
      border-radius: 8px;
      padding: 14px 24px;
      font-family: 'Inter', sans-serif;
      font-size: 15px;
      font-weight: 600;
      color: var(--navy);
      cursor: pointer;
      margin-bottom: 20px;
      transition: background 0.2s, transform 0.1s;
    }

    .btn-login:hover {
      background: var(--gold-hover);
    }

    .btn-login:active {
      transform: scale(0.99);
    }

    .social-divider {
      text-align: center;
      font-size: 12px;
      color: var(--muted);
      margin: 20px 0;
    }

    .social-divider::before,
    .social-divider::after {
      content: '';
      display: inline-block;
      width: 40%;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
      margin: 0 10px;
    }

    .social-buttons {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 12px;
    }

    .btn-social {
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 10px 12px;
      font-family: 'Inter', sans-serif;
      font-size: 12px;
      font-weight: 500;
      color: var(--text);
      cursor: pointer;
      transition: border-color 0.2s, background 0.2s;
    }

    .btn-social:hover {
      border-color: var(--gold);
      background: var(--bg);
    }

    .footer {
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid var(--border);
      text-align: center;
      font-size: 12px;
      color: var(--muted);
    }

    .footer a {
      color: var(--gold);
      text-decoration: none;
      font-weight: 500;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 400px) {
      .auth-box {
        padding: 36px 24px 24px;
      }
      .social-buttons {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <div class="auth-wrapper">
    <div class="auth-box">
      <div class="brand">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
          <circle cx="12" cy="12" r="3" />
          <path d="M12 2c2.5 3.5 2.5 7 0 10-2.5-3-2.5-6.5 0-10z" />
          <path d="M12 22c-2.5-3.5-2.5-7 0-10 2.5 3 2.5 6.5 0 10z" />
          <path d="M2 12c3.5-2.5 7-2.5 10 0-3 2.5-6.5 2.5-10 0z" />
          <path d="M22 12c-3.5 2.5-7 2.5-10 0 3-2.5 6.5-2.5 10 0z" />
        </svg>
        <span class="brand-name">Eventora</span>
      </div>

      <?php if (!empty($login_err)): ?>
        <div class="error-msg">
          <?php echo htmlspecialchars($login_err); ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <input type="email" class="form-control icon-email" id="email" name="email" placeholder="Enter email address" value="<?php echo htmlspecialchars($email ?? ''); ?>" required />

        <input type="password" class="form-control icon-password" id="password" name="password" placeholder="••••••••••••" required />

        <div class="remember-forgot">
          <label class="remember-me">
            <input type="checkbox" name="remember" />
            Remember me
          </label>
          <a href="#" class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn-login">Sign In</button>

        <div class="social-divider">or sign in with</div>

        <div class="social-buttons">
          <button type="button" class="btn-social">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#4285F4"><path d="M23.52 12.27c0-.85-.08-1.68-.22-2.48H12v4.69h6.46a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.58-5.17 3.58-8.83z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.09A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.29a7.18 7.18 0 0 1 0-4.58V6.62H1.29a12 12 0 0 0 0 10.76l3.99-3.09z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.09c.95-2.85 3.6-4.96 6.72-4.96z"/></svg>
            Google
          </button>
          <button type="button" class="btn-social">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
            Apple
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function togglePassword(fieldId) {
      const input = document.getElementById(fieldId);
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  </script>
</body>
</html>
