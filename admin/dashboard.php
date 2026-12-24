<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/db.php';
if ($conn === null) { http_response_code(503); exit('Database unavailable. Please try again later.'); }
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

function e($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
$types = ['Wedding', 'Engagement', 'Birthday', 'Baby Shower', 'Corporate', 'Conference/Seminar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403); exit('Invalid request token. Refresh and try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $tab = 'bookings';
    $msg = 'Nothing was changed.';
    $run = function ($sql, $t, ...$v) use ($conn) {
        $s = $conn->prepare($sql); $s->bind_param($t, ...$v); $s->execute(); return $s;
    };

    if ($action === 'approve' || $action === 'reject') {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        if ($run("UPDATE bookings SET status=? WHERE booking_id=? AND status='pending'", 'si', $status, $id)->affected_rows) $msg = "Booking $status.";
    } elseif ($action === 'delete') {
        if ($run('DELETE FROM bookings WHERE booking_id=?', 'i', $id)->affected_rows) $msg = 'Booking deleted.';
    } elseif ($action === 'delete_user') {
        $tab = 'users';
        if ($run('DELETE FROM users WHERE user_id=?', 'i', $id)->affected_rows) $msg = 'User deleted.';
    } elseif ($action === 'add') {
        $user = (int)$_POST['user_id']; $hall = (int)$_POST['hall_id']; $guests = (int)$_POST['guests'];
        $type = $_POST['event_type'] ?? ''; $date = $_POST['event_date'] ?? ''; $time = $_POST['event_time'] ?? '';
        $cap = $run('SELECT capacity FROM halls WHERE hall_id=?', 'i', $hall)->get_result()->fetch_row()[0] ?? 0;
        if (!in_array($type, $types, true) || !$date || !$time || $date < date('Y-m-d')) $msg = 'Enter a valid event type, future date and time.';
        elseif ($guests < 1 || $guests > $cap) $msg = "Guests must be between 1 and $cap for that hall.";
        elseif ($run("SELECT 1 FROM bookings WHERE hall_id=? AND event_date=? AND status='approved'", 'is', $hall, $date)->get_result()->num_rows) $msg = 'That hall is already booked on this date.';
        else {
            $run('INSERT INTO bookings (user_id,hall_id,event_type,event_date,event_time,guests) VALUES (?,?,?,?,?,?)', 'iisssi', $user, $hall, $type, $date, $time, $guests);
            $msg = 'Booking created.';
        }
    } elseif ($action === 'settings') {
        $tab = 'settings';
        $email = trim($_POST['admin_email'] ?? ''); $phone = trim($_POST['contact_number'] ?? '');
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && $phone !== '') {
            $run('UPDATE site_settings SET admin_email=?, contact_number=? WHERE id=1', 'ss', $email, $phone);
            $msg = 'Settings saved.';
        } else $msg = 'Enter a valid email and contact number.';
    }
    $_SESSION['flash'] = $msg;
    header("Location: dashboard.php?tab=$tab"); exit;
}

$all = fn($sql) => $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
$bookings = $all('SELECT b.*, u.full_name, u.email, u.phone, h.hall_name FROM bookings b LEFT JOIN users u USING(user_id) LEFT JOIN halls h USING(hall_id) ORDER BY b.created_at DESC');
$users = $all('SELECT user_id, full_name, email, phone FROM users ORDER BY user_id DESC');
$halls = $all('SELECT * FROM halls ORDER BY hall_id');
$settings = $all('SELECT * FROM site_settings WHERE id=1')[0] ?? [];
$counts = array_count_values(array_column($bookings, 'status'));
$upcoming = count(array_filter($bookings, fn($b) => $b['status'] === 'approved' && $b['event_date'] >= date('Y-m-d') && str_starts_with($b['event_date'], date('Y-m'))));
$byType = array_count_values(array_filter(array_column($bookings, 'event_type')));
$byHall = array_count_values(array_filter(array_column($bookings, 'hall_name')));
$tab = in_array($_GET['tab'] ?? '', ['analytics', 'users', 'settings'], true) ? $_GET['tab'] : 'bookings';
$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);

$csrf = '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
$card = 'bg-white border border-slate-200 rounded-2xl shadow-sm';
$input = 'w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500';
$primary = 'px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-800 text-white text-sm font-semibold';
$th = 'bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500 [&>th]:px-4 [&>th]:py-3.5';
$badge = ['pending' => 'bg-amber-50 text-amber-700 border-amber-200', 'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'rejected' => 'bg-rose-50 text-rose-700 border-rose-200', 'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200'];

function iconBtn($csrf, $action, $id, $icon, $label, $color, $confirm = '') {
    $c = $confirm ? ' data-confirm="' . e($confirm) . '"' : '';
    return "<form method=\"post\"$c>$csrf<input type=\"hidden\" name=\"id\" value=\"" . (int)$id . "\"><button name=\"action\" value=\"$action\" title=\"$label\" aria-label=\"$label\" class=\"p-1.5 rounded-lg border $color\"><i data-lucide=\"$icon\" class=\"w-4 h-4\"></i></button></form>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Eventora — Banquet Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<style>body{font-family:Inter,system-ui,sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">

<header class="bg-[#1E1B4B] text-white sticky top-0 z-30">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <span class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center"><i data-lucide="sparkles" class="w-5 h-5"></i></span>
      <div class="leading-tight"><h1 class="font-bold">Eventora</h1><p class="text-[11px] text-indigo-200">Banquet Management</p></div>
    </div>
    <div class="flex items-center gap-3 text-sm">
      <span class="hidden md:block bg-white/5 border border-white/10 rounded-lg px-3 py-1.5">Welcome, <b><?= e($_SESSION['admin_username'] ?? 'Admin') ?></b></span>
      <a href="?tab=bookings&status=pending" title="<?= $counts['pending'] ?? 0 ?> pending" class="relative p-2"><i data-lucide="bell" class="w-5 h-5"></i><?php if (!empty($counts['pending'])): ?><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-400"></span><?php endif; ?></a>
      <a href="logout.php" class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-rose-500/15 border border-rose-400/30 text-rose-200 hover:bg-rose-600 hover:text-white"><i data-lucide="log-out" class="w-4 h-4"></i>Logout</a>
    </div>
  </div>
</header>

<nav class="bg-white border-b border-slate-200 sticky top-16 z-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 flex gap-2 overflow-x-auto">
  <?php foreach (['bookings' => 'calendar-check-2', 'analytics' => 'bar-chart-3', 'users' => 'users', 'settings' => 'settings'] as $t => $icon): ?>
    <a href="?tab=<?= $t ?>" class="flex items-center gap-2 px-4 py-3.5 text-sm font-semibold border-b-2 <?= $t === $tab ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800' ?>"><i data-lucide="<?= $icon ?>" class="w-4 h-4"></i><?= ucfirst($t) ?></a>
  <?php endforeach; ?>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-8 py-8 space-y-6">
<?php if ($tab === 'bookings'): ?>
  <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
  <?php foreach ([['Total Bookings', count($bookings), 'calendar-days', 'bg-indigo-50 text-indigo-600'], ['Pending Requests', $counts['pending'] ?? 0, 'clock', 'bg-amber-50 text-amber-600'], ['Approved', $counts['approved'] ?? 0, 'check-circle', 'bg-emerald-50 text-emerald-600'], ['Upcoming This Month', $upcoming, 'party-popper', 'bg-sky-50 text-sky-600']] as [$label, $n, $icon, $color]): ?>
    <div class="<?= $card ?> p-5 flex justify-between">
      <div><p class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?= $label ?></p><p class="text-3xl font-bold mt-2"><?= $n ?></p></div>
      <span class="w-11 h-11 rounded-xl flex items-center justify-center <?= $color ?>"><i data-lucide="<?= $icon ?>" class="w-5 h-5"></i></span>
    </div>
  <?php endforeach; ?>
  </div>

  <div class="<?= $card ?> p-4 flex flex-col lg:flex-row gap-3">
    <input id="q" placeholder="Search customer, email, or event..." class="<?= $input ?> lg:max-w-md">
    <select id="status" class="<?= $input ?> lg:w-44"><option value="">All Statuses</option><?php foreach (array_keys($badge) as $s): ?><option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
    <select id="hall" class="<?= $input ?> lg:w-48"><option value="">All Halls</option><?php foreach ($halls as $h): ?><option><?= e($h['hall_name']) ?></option><?php endforeach; ?></select>
    <button onclick="addDlg.showModal()" class="<?= $primary ?> lg:ml-auto shrink-0">+ Add Booking</button>
  </div>

  <div class="<?= $card ?> overflow-x-auto">
    <table class="w-full min-w-[760px] text-left text-sm">
      <thead><tr class="<?= $th ?>"><th>Customer &amp; Contact</th><th>Event Type</th><th>Hall</th><th>Date &amp; Guests</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
      <tbody class="divide-y divide-slate-100">
      <?php foreach ($bookings as $b): $id = $b['booking_id']; ?>
        <tr class="row hover:bg-slate-50" data-status="<?= e($b['status']) ?>" data-hall="<?= e($b['hall_name']) ?>" data-q="<?= e(strtolower($b['full_name'] . ' ' . $b['email'] . ' ' . $b['event_type'])) ?>">
          <td class="p-4"><p class="font-semibold"><?= e($b['full_name']) ?></p><p class="text-xs text-slate-500"><?= e($b['email']) ?></p></td>
          <td class="p-4 font-medium"><?= e($b['event_type']) ?></td>
          <td class="p-4"><?= e($b['hall_name']) ?></td>
          <td class="p-4"><p class="font-medium"><?= e($b['event_date']) ?></p><p class="text-xs text-slate-500"><?= (int)$b['guests'] ?> guests · <?= e(substr($b['event_time'] ?? '', 0, 5)) ?></p></td>
          <td class="p-4"><span class="px-2.5 py-1 rounded-full border text-xs font-semibold <?= $badge[$b['status']] ?? '' ?>"><?= ucfirst(e($b['status'])) ?></span></td>
          <td class="p-4"><div class="flex justify-end gap-1.5">
            <?php if ($b['status'] === 'pending') echo iconBtn($csrf, 'approve', $id, 'check', 'Approve', 'bg-emerald-50 text-emerald-700 border-emerald-200'), iconBtn($csrf, 'reject', $id, 'x', 'Reject', 'bg-amber-50 text-amber-700 border-amber-200'); ?>
            <button title="View details" aria-label="View details" class="view p-1.5 rounded-lg border bg-slate-100 text-slate-600" data-info="<?= e(json_encode(['Customer' => $b['full_name'], 'Phone' => $b['phone'], 'Event' => $b['event_type'], 'Hall' => $b['hall_name'], 'Date' => $b['event_date'] . ' ' . $b['event_time'], 'Guests' => $b['guests'], 'Services' => $b['additional_services'], 'Notes' => $b['special_notes'], 'Request' => $b['special_request']])) ?>"><i data-lucide="eye" class="w-4 h-4"></i></button>
            <?= iconBtn($csrf, 'delete', $id, 'trash-2', 'Delete', 'bg-rose-50 text-rose-600 border-rose-200', 'Delete this booking? This cannot be undone.') ?>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p id="count" class="px-4 py-3 border-t border-slate-100 text-xs text-slate-500"></p>
  </div>

  <dialog id="addDlg" class="rounded-2xl w-full max-w-lg p-6 backdrop:bg-slate-900/60">
    <form method="post" class="grid sm:grid-cols-2 gap-4 text-xs font-semibold text-slate-700"><?= $csrf ?>
      <h3 class="sm:col-span-2 text-base font-bold">Create New Booking</h3>
      <label class="sm:col-span-2">Registered customer<select name="user_id" required class="<?= $input ?>"><?php foreach ($users as $u): ?><option value="<?= (int)$u['user_id'] ?>"><?= e($u['full_name'] . ' (' . $u['email'] . ')') ?></option><?php endforeach; ?></select></label>
      <label>Event type<select name="event_type" class="<?= $input ?>"><?php foreach ($types as $t): ?><option><?= $t ?></option><?php endforeach; ?></select></label>
      <label>Hall<select name="hall_id" class="<?= $input ?>"><?php foreach ($halls as $h): ?><option value="<?= (int)$h['hall_id'] ?>"><?= e($h['hall_name']) ?> (<?= (int)$h['capacity'] ?>)</option><?php endforeach; ?></select></label>
      <label>Date<input type="date" name="event_date" min="<?= date('Y-m-d') ?>" required class="<?= $input ?>"></label>
      <label>Time<input type="time" name="event_time" required class="<?= $input ?>"></label>
      <label>Guests<input type="number" name="guests" min="1" required class="<?= $input ?>"></label>
      <div class="sm:col-span-2 flex justify-end gap-2"><button type="button" onclick="addDlg.close()" class="px-4 py-2 text-sm">Cancel</button><button name="action" value="add" class="<?= $primary ?>">Create Booking</button></div>
    </form>
  </dialog>
  <dialog id="viewDlg" class="rounded-2xl w-full max-w-md p-6 backdrop:bg-slate-900/60">
    <h3 class="font-bold mb-4">Booking Details</h3><dl id="info" class="grid grid-cols-[6rem_1fr] gap-2 text-sm"></dl>
    <form method="dialog" class="mt-5 text-right"><button class="<?= $primary ?>">Close</button></form>
  </dialog>

<?php elseif ($tab === 'analytics'): ?>
  <div class="grid lg:grid-cols-3 gap-6">
    <div class="<?= $card ?> p-6 lg:col-span-2"><h3 class="font-bold mb-4">Bookings by Event Type</h3><div class="h-72"><canvas id="typeChart"></canvas></div></div>
    <div class="<?= $card ?> p-6"><h3 class="font-bold mb-4">Hall Utilization</h3><div class="h-72"><canvas id="hallChart"></canvas></div></div>
  </div>
  <p class="text-sm text-slate-600">Approval rate: <b><?= $bookings ? round(($counts['approved'] ?? 0) / count($bookings) * 100) : 0 ?>%</b></p>
  <button onclick="print()" class="<?= $primary ?>">Download Report</button>

<?php elseif ($tab === 'users'): ?>
  <div class="<?= $card ?> overflow-x-auto"><table class="w-full text-left text-sm">
    <thead><tr class="<?= $th ?>"><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr></thead>
    <tbody class="divide-y divide-slate-100"><?php foreach ($users as $u): ?>
      <tr><td class="p-4 font-semibold"><?= e($u['full_name']) ?></td><td class="p-4"><?= e($u['email']) ?></td><td class="p-4"><?= e($u['phone']) ?></td>
      <td class="p-4"><div class="flex"><?= iconBtn($csrf, 'delete_user', $u['user_id'], 'trash-2', 'Delete user', 'bg-rose-50 text-rose-600 border-rose-200', 'Delete this user and all of their bookings?') ?></div></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>

<?php else: ?>
  <div class="grid lg:grid-cols-5 gap-6">
    <div class="<?= $card ?> p-6 lg:col-span-3 space-y-3"><h3 class="font-bold">Banquet Halls</h3>
      <?php foreach ($halls as $h): ?><div class="flex justify-between p-4 rounded-xl border border-slate-200 text-sm"><b><?= e($h['hall_name']) ?></b><span class="text-slate-500">Up to <?= (int)$h['capacity'] ?> guests</span></div><?php endforeach; ?>
    </div>
    <form method="post" class="<?= $card ?> p-6 lg:col-span-2 space-y-4 text-xs font-semibold text-slate-700"><?= $csrf ?>
      <h3 class="text-base font-bold">General Settings</h3>
      <label class="block">Contact email<input type="email" name="admin_email" required value="<?= e($settings['admin_email'] ?? '') ?>" class="<?= $input ?>"></label>
      <label class="block">Contact number<input name="contact_number" required value="<?= e($settings['contact_number'] ?? '') ?>" class="<?= $input ?>"></label>
      <button name="action" value="settings" class="<?= $primary ?> w-full">Save Settings</button>
    </form>
  </div>
<?php endif; ?>
</main>

<?php if ($flash): ?><div id="toast" role="status" class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white text-sm px-4 py-3 rounded-xl shadow-lg"><?= e($flash) ?></div><?php endif; ?>

<script>
lucide.createIcons();
setTimeout(() => document.getElementById('toast')?.remove(), 4000);
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));

const q = document.getElementById('q');
if (q) {
  const rows = [...document.querySelectorAll('.row')], s = document.getElementById('status'), h = document.getElementById('hall');
  const filter = () => {
    let n = 0;
    rows.forEach(r => {
      const ok = r.dataset.q.includes(q.value.trim().toLowerCase()) && (!s.value || r.dataset.status === s.value) && (!h.value || r.dataset.hall === h.value);
      r.hidden = !ok; if (ok) n++;
    });
    document.getElementById('count').textContent = `Showing ${n} of ${rows.length} bookings`;
  };
  [q, s, h].forEach(el => el.addEventListener('input', filter));
  filter();
  document.querySelectorAll('.view').forEach(btn => btn.addEventListener('click', () => {
    const cells = Object.entries(JSON.parse(btn.dataset.info)).flatMap(([k, v]) => {
      const dt = document.createElement('dt'), dd = document.createElement('dd');
      dt.textContent = k; dt.className = 'text-slate-500'; dd.textContent = v || '—';
      return [dt, dd];
    });
    document.getElementById('info').replaceChildren(...cells);
    viewDlg.showModal();
  }));
}

const chart = (id, type, data, colors) => {
  const el = document.getElementById(id);
  if (el) new Chart(el, { type, data: { labels: Object.keys(data), datasets: [{ label: 'Bookings', data: Object.values(data), backgroundColor: colors }] }, options: { maintainAspectRatio: false } });
};
chart('typeChart', 'bar', <?= json_encode((object)$byType, JSON_HEX_TAG) ?>, '#4F46E5');
chart('hallChart', 'doughnut', <?= json_encode((object)$byHall, JSON_HEX_TAG) ?>, ['#4F46E5', '#10B981', '#F59E0B', '#0EA5E9']);
</script>
</body>
</html>
