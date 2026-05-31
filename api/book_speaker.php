<?php
// api/book_speaker.php
require_once '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$speaker_id      = (int)($_POST['speaker_id'] ?? 0);
$renter_name     = trim($_POST['renter_name'] ?? '');
$renter_phone    = trim($_POST['renter_phone'] ?? '');
$rental_date     = $_POST['rental_date'] ?? '';
$duration        = (int)($_POST['duration_nights'] ?? 1);
$delivery_addr   = trim($_POST['delivery_address'] ?? '');

if (!$speaker_id || !$renter_name || !$renter_phone || !$rental_date || !$delivery_addr) {
    jsonResponse(['error' => 'All fields are required'], 400);
}

// Get speaker price
$stmt = $pdo->prepare("SELECT * FROM speakers WHERE id = ? AND is_active = 1");
$stmt->execute([$speaker_id]);
$speaker = $stmt->fetch();

if (!$speaker) {
    jsonResponse(['error' => 'Speaker not found'], 404);
}

// Check no overlapping booking (Interval overlap algorithm)
$stmt = $pdo->prepare("SELECT id FROM bookings 
    WHERE speaker_id = ? 
      AND status NOT IN ('cancelled')
      AND rental_date <= DATE_ADD(?, INTERVAL (? - 1) DAY)
      AND DATE_ADD(rental_date, INTERVAL (duration_nights - 1) DAY) >= ?");
$stmt->execute([$speaker_id, $rental_date, $duration, $rental_date]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'Speaker already booked for this period'], 409);
}

$total = $speaker['price_per_night'] * $duration;

$stmt = $pdo->prepare("INSERT INTO bookings 
    (speaker_id, renter_id, renter_name, renter_phone, rental_date, duration_nights, delivery_address, total_price)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $speaker_id,
    $_SESSION['user_id'],
    $renter_name,
    $renter_phone,
    $rental_date,
    $duration,
    $delivery_addr,
    $total
]);

jsonResponse(['success' => true, 'booking_id' => $pdo->lastInsertId(), 'total' => $total]);
?>


