<?php
header('Location: user/register.php');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eventora — Luxury Banquets &amp; Event Venues</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg-navy: #0b1120;
      --bg-canvas: #0f172a;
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
      --emerald: #34d399;
      --emerald-bg: rgba(16, 185, 129, 0.14);
      --amber: #fbbf24;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
      font-size: 15px;
      line-height: 1.55;
      color: var(--text-main);
      background:
        radial-gradient(ellipse 80% 45% at 50% 0%, var(--bg-glow) 0%, var(--bg-canvas) 55%, var(--bg-navy) 100%);
      min-height: 100vh;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    button,
    input,
    select {
      font-family: inherit;
    }

    /* Top Navigation Bar */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 40;
      backdrop-filter: blur(12px);
      background: rgba(11, 17, 32, 0.86);
      border-bottom: 1px solid var(--border-subtle);
    }

    .topbar-inner {
      max-width: 1240px;
      margin: 0 auto;
      padding: 14px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .brand svg {
      width: 28px;
      height: 28px;
      color: var(--gold);
    }

    .brand-name {
      font-family: 'Playfair Display', serif;
      font-size: 23px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 0.02em;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 22px;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--text-muted);
    }

    .nav-links a:hover {
      color: var(--gold);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .btn-ghost {
      padding: 8px 14px;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-main);
      background: transparent;
      border: 1px solid var(--border-subtle);
      border-radius: 9px;
      cursor: pointer;
      transition: border-color 0.2s, color 0.2s;
    }

    .btn-ghost:hover {
      border-color: var(--border-gold);
      color: var(--gold);
    }

    .btn-gold {
      padding: 9px 16px;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--text-dark);
      background: var(--gold);
      border: 1px solid transparent;
      border-radius: 9px;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(236, 208, 143, 0.16);
      transition: background-color 0.2s, transform 0.12s;
    }

    .btn-gold:hover {
      background: var(--gold-hover);
    }

    .btn-gold:active {
      transform: scale(0.99);
    }

    /* Hero Section */
    .hero {
      position: relative;
      max-width: 1240px;
      margin: 24px auto 0;
      padding: 0 24px;
    }

    .hero-frame {
      position: relative;
      min-height: 540px;
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
      box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55);
      background:
        linear-gradient(95deg, rgba(11, 17, 32, 0.94) 0%, rgba(11, 17, 32, 0.72) 52%, rgba(11, 17, 32, 0.35) 100%),
        radial-gradient(circle at 80% 35%, #2a241b 0%, var(--card-bg) 65%);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 48px;
    }

    .hero-copy {
      max-width: 600px;
      position: relative;
      z-index: 2;
    }

    .eyebrow {
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 14px;
    }

    .hero-copy h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(34px, 4.6vw, 52px);
      font-weight: 700;
      line-height: 1.12;
      color: var(--text-main);
      margin-bottom: 16px;
    }

    .hero-copy p {
      font-size: 15.5px;
      color: #d1d5db;
      max-width: 520px;
    }

    /* Search & Availability Bar */
    .search-panel {
      position: relative;
      z-index: 2;
      margin-top: 32px;
      background: rgba(18, 26, 43, 0.9);
      backdrop-filter: blur(14px);
      border: 1px solid var(--border-gold);
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
    }

    .search-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
      gap: 12px;
      align-items: end;
    }

    .field-label {
      display: block;
      font-size: 12px;
      font-weight: 500;
      color: var(--text-muted);
      margin-bottom: 6px;
    }

    .field-control {
      width: 100%;
      padding: 11px 12px;
      font-size: 13.5px;
      color: var(--text-main);
      background: var(--input-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 9px;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .field-control:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(236, 208, 143, 0.14);
    }

    .hero-meta {
      margin-top: 14px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 12.5px;
      color: var(--text-muted);
    }

    .proof-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px;
    }

    .proof-row strong {
      color: var(--gold);
      font-weight: 600;
    }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: var(--emerald-bg);
      border: 1px solid rgba(52, 211, 153, 0.35);
      color: var(--emerald);
      font-size: 12px;
      font-weight: 500;
    }

    /* Sections */
    .section {
      max-width: 1240px;
      margin: 64px auto 0;
      padding: 0 24px;
    }

    .section-head {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 24px;
    }

    .section-head h2 {
      font-family: 'Playfair Display', serif;
      font-size: 30px;
      font-weight: 700;
      color: var(--text-main);
    }

    .section-head h2 span {
      color: var(--gold);
    }

    .section-head p {
      font-size: 14px;
      color: var(--text-muted);
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    .service-card {
      background: var(--card-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
      transition: border-color 0.2s, transform 0.2s;
    }

    .service-card:hover {
      border-color: var(--border-gold);
      transform: translateY(-3px);
    }

    .service-thumb {
      position: relative;
      height: 170px;
      background-color: var(--input-bg);
      background-size: cover;
      background-position: center;
    }

    .service-thumb::after {
      content: '';
      position: inset;
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(18, 26, 43, 0.92), transparent 60%);
    }

    .rating-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 2;
      padding: 4px 9px;
      border-radius: 999px;
      background: rgba(11, 17, 32, 0.85);
      border: 1px solid var(--border-gold);
      color: var(--amber);
      font-size: 12px;
      font-weight: 600;
    }

    .service-body {
      padding: 18px;
    }

    .service-body h3 {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 600;
      color: var(--gold);
      margin-bottom: 6px;
    }

    .service-body p {
      font-size: 13.5px;
      color: var(--text-muted);
      margin-bottom: 12px;
    }

    .service-meta {
      display: flex;
      justify-content: space-between;
      font-size: 12.5px;
      color: var(--text-main);
      border-top: 1px solid var(--border-subtle);
      padding-top: 10px;
    }

    /* Footer */
    .footer {
      max-width: 1240px;
      margin: 72px auto 40px;
      padding: 24px;
      border-top: 1px solid var(--border-subtle);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      font-size: 13px;
      color: var(--text-muted);
    }

    /* Auth Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      z-index: 60;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(7, 11, 22, 0.78);
      backdrop-filter: blur(8px);
    }

    .modal-backdrop.open {
      display: flex;
    }

    .auth-card {
      width: 100%;
      max-width: 420px;
      background:
        radial-gradient(circle at top center, rgba(30, 41, 59, 0.55), var(--card-bg) 70%);
      border: 1px solid var(--border-gold);
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 28px 70px rgba(0, 0, 0, 0.65);
      position: relative;
    }

    .modal-close {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid var(--border-subtle);
      background: var(--input-bg);
      color: var(--text-muted);
      font-size: 18px;
      cursor: pointer;
    }

    .modal-close:hover {
      color: var(--gold);
      border-color: var(--border-gold);
    }

    .auth-title {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--gold);
      text-align: center;
      margin-bottom: 6px;
    }

    .auth-sub {
      text-align: center;
      font-size: 13.5px;
      color: var(--text-muted);
      margin-bottom: 22px;
    }

    .input-wrap {
      position: relative;
      margin-bottom: 14px;
    }

    .input-wrap input {
      width: 100%;
      padding: 11px 40px 11px 12px;
      font-size: 14px;
      color: var(--text-main);
      background: var(--input-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 9px;
      outline: none;
    }

    .input-wrap input:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(236, 208, 143, 0.14);
    }

    .eye-btn {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 12px;
      cursor: pointer;
    }

    .oauth-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 14px;
    }

    .oauth-btn {
      padding: 10px;
      border-radius: 9px;
      border: 1px solid var(--border-subtle);
      background: var(--input-bg);
      color: var(--text-main);
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
    }

    .oauth-btn:hover {
      border-color: var(--border-gold);
    }

    @media (max-width: 980px) {
      .nav-links {
        display: none;
      }
      .search-grid {
        grid-template-columns: 1fr 1fr;
      }
      .services-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 640px) {
      .hero-frame {
        padding: 28px 20px;
      }
      .search-grid,
      .services-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <header class="topbar">
    <div class="topbar-inner">
      <a href="index.php" class="brand">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <circle cx="12" cy="12" r="3" />
          <path d="M12 2c2.5 3.5 2.5 7 0 10-2.5-3-2.5-6.5 0-10z" />
          <path d="M12 22c-2.5-3.5-2.5-7 0-10 2.5 3 2.5 6.5 0 10z" />
          <path d="M2 12c3.5-2.5 7-2.5 10 0-3 2.5-6.5 2.5-10 0z" />
          <path d="M22 12c-3.5 2.5-7 2.5-10 0 3-2.5 6.5-2.5 10 0z" />
        </svg>
        <span class="brand-name">Eventora</span>
      </a>

      <nav class="nav-links" aria-label="Primary">
        <a href="#services">Venues</a>
        <a href="#services">Banquets &amp; Halls</a>
        <a href="#services">Catering</a>
        <a href="#services">Floral &amp; Decor</a>
        <a href="admin/login.php">Admin Portal</a>
      </nav>

      <div class="nav-actions">
        <button type="button" class="btn-ghost" onclick="openAuth('login')">Sign In</button>
        <a href="#booking-search" class="btn-gold">Book Event</a>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="hero-frame">
        <div class="hero-copy">
          <p class="eyebrow">Eventora &amp; Luxury Venues</p>
          <h1>Celebrate Your Special Moments With Us.</h1>
          <p>Discover and book grand reception halls, bespoke catering, and full-service event coordination with real-time availability.</p>
        </div>

        <form id="booking-search" class="search-panel" action="user/dashboard.php" method="GET">
          <input type="hidden" name="tab" value="new_booking">
          <div class="search-grid">
            <div>
              <label class="field-label" for="event_type">Event Type</label>
              <select id="event_type" name="event_type" class="field-control">
                <option value="grand-wedding">Grand Wedding</option>
                <option value="corporate-gala">Corporate Gala</option>
                <option value="birthday">Birthday Celebration</option>
                <option value="reception">Reception Hall</option>
              </select>
            </div>
            <div>
              <label class="field-label" for="guests">Guest Count</label>
              <select id="guests" name="guests" class="field-control">
                <option value="50-150">50 – 150 Guests</option>
                <option value="150-300" selected>150 – 300 Guests</option>
                <option value="300-600">300 – 600 Guests</option>
              </select>
            </div>
            <div>
              <label class="field-label" for="event_date">Event Date</label>
              <input id="event_date" name="event_date" type="date" class="field-control" />
            </div>
            <div>
              <label class="field-label" for="venue_style">Venue Style</label>
              <select id="venue_style" name="venue_style" class="field-control">
                <option value="royal-ballroom">Royal Ballroom</option>
                <option value="garden-pavilion">Garden Pavilion</option>
                <option value="skyline-lounge">Skyline Lounge</option>
              </select>
            </div>
            <button type="submit" class="btn-gold">Check Availability</button>
          </div>

          <div class="hero-meta">
            <div class="proof-row">
              <span><strong>4.9★</strong> Rated</span>
              <span><strong>1,200+</strong> Verified Venues</span>
              <span>Bespoke Catering Included</span>
            </div>
            <span class="status-pill">Live Booking Slot Sync</span>
          </div>
        </form>
      </div>
    </section>

    <section id="services" class="section">
      <div class="section-head">
        <div>
          <h2>Our Specialized <span>Event Services</span></h2>
          <p>Curated spaces and coordinated packages tailored to your guest list.</p>
        </div>
        <a href="user/new_booking.php" class="btn-ghost">Custom Package</a>
      </div>

      <div class="services-grid">
        <article class="service-card">
          <div class="service-thumb" style="background-image: linear-gradient(135deg, #493b2e, #172136);">
            <span class="rating-badge">4.9 ★</span>
          </div>
          <div class="service-body">
            <h3>Grand Wedding Venues</h3>
            <p>Chandelier ballrooms, stage lighting, and dedicated bridal hospitality.</p>
            <div class="service-meta">
              <span>Up to 600 guests</span>
              <span>Full Decor</span>
            </div>
          </div>
        </article>

        <article class="service-card">
          <div class="service-thumb" style="background-image: linear-gradient(135deg, #253d50, #172136);">
            <span class="rating-badge">4.8 ★</span>
          </div>
          <div class="service-body">
            <h3>Corporate Galas &amp; Summits</h3>
            <p>Acoustic halls, AV projection suites, and executive banquet service.</p>
            <div class="service-meta">
              <span>Up to 450 guests</span>
              <span>AV Ready</span>
            </div>
          </div>
        </article>

        <article class="service-card">
          <div class="service-thumb" style="background-image: linear-gradient(135deg, #4b3345, #172136);">
            <span class="rating-badge">4.9 ★</span>
          </div>
          <div class="service-body">
            <h3>Luxury Catering &amp; Floral</h3>
            <p>Multi-course tasting menus, live stations, and custom floral arches.</p>
            <div class="service-meta">
              <span>Custom Menus</span>
              <span>On-Site Chef</span>
            </div>
          </div>
        </article>
      </div>
    </section>
  </main>

  <footer class="footer">
    <span>Eventora — Banquets, Venues &amp; Event Management</span>
    <div>
      <a href="user/login.php" style="margin-right: 16px;">User Login</a>
      <a href="user/register.php" style="margin-right: 16px;">Register</a>
      <a href="admin/login.php">Admin</a>
    </div>
  </footer>

  <!-- Centered Auth Modal -->
  <div id="authModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="authTitle">
    <div class="auth-card">
      <button type="button" class="modal-close" aria-label="Close modal" onclick="closeAuth()">&times;</button>
      <h2 id="authTitle" class="auth-title">Welcome Back</h2>
      <p id="authSub" class="auth-sub">Sign in to manage your bookings and events</p>

      <form id="authForm" action="user/login.php" method="POST">
        <input type="hidden" name="next" id="authNext">
        <div id="nameField" class="input-wrap" style="display: none;">
          <input type="text" name="full_name" placeholder="Full Name" />
        </div>
        <div class="input-wrap">
          <input type="email" name="email" placeholder="Email Address" required />
        </div>
        <div class="input-wrap">
          <input id="authPass" type="password" name="password" placeholder="Password" required />
          <button type="button" class="eye-btn" onclick="toggleAuthPass()">Show</button>
        </div>
        <button id="authSubmit" type="submit" class="btn-gold" style="width: 100%; padding: 12px;">Sign In</button>
      </form>

      <div class="oauth-row">
        <button type="button" class="oauth-btn">Google</button>
        <button type="button" class="oauth-btn">Apple</button>
      </div>
    </div>
  </div>

  <script>
    const modal = document.getElementById('authModal');
    const title = document.getElementById('authTitle');
    const sub = document.getElementById('authSub');
    const nameField = document.getElementById('nameField');
    const submitBtn = document.getElementById('authSubmit');
    const form = document.getElementById('authForm');

    function openAuth(mode) {
      const isRegister = mode === 'register';
      title.textContent = isRegister ? 'Create Account' : 'Welcome Back';
      sub.textContent = isRegister ? 'Join Eventora to reserve venues & catering' : 'Sign in to manage your bookings and events';
      nameField.style.display = isRegister ? 'block' : 'none';
      submitBtn.textContent = isRegister ? 'Create Account' : 'Sign In';
      form.action = isRegister ? 'user/register.php' : 'user/login.php';
      document.getElementById('authNext').value = '';
      modal.classList.add('open');
    }

    // Check Availability: visitors sign in first, signed-in users go straight to booking
    const isLoggedIn = <?php echo json_encode(isset($_SESSION['user_id'])); ?>;

    document.getElementById('booking-search').addEventListener('submit', (e) => {
      if (isLoggedIn) return;
      e.preventDefault();
      openAuth('login');
      document.getElementById('authNext').value = 'new_booking';
    });

    function closeAuth() {
      modal.classList.remove('open');
    }

    function toggleAuthPass() {
      const input = document.getElementById('authPass');
      input.type = input.type === 'password' ? 'text' : 'password';
    }

    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeAuth();
    });
  </script>
</body>
</html>
