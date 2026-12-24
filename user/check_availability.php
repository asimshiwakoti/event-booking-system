
<?php

require_once __DIR__ . "/../config/db.php";

$hall = $_POST['hall'] ?? "";
$date = $_POST['date'] ?? "";
$time = $_POST['time'] ?? "";

if (!$hall || !$date || !$time) {
    echo "";
    exit;
}

/* 🔹 Convert hall name → hall_id */
$hall_id = null;

$stmtHall = $conn->prepare("SELECT hall_id FROM halls WHERE hall_name = ?");
$stmtHall->bind_param("s", $hall);
$stmtHall->execute();
$stmtHall->bind_result($hall_id_found);

if ($stmtHall->fetch()) {
    $hall_id = $hall_id_found;
}
$stmtHall->close();

if (!$hall_id) {
    echo "Invalid hall selected.";
    exit;
}

/* 🔹 Availability check (FIXED) */
$sql = "SELECT * 
        FROM bookings 
        WHERE hall_id = ? 
        AND event_date = ? 
        AND event_time = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $hall_id, $date, $time);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "$hall is already booked at this date and time!";
} else {
    echo "$hall is available!";
}

$stmt->close();

?>
```
