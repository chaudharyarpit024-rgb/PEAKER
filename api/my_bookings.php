<?php
// api/my_bookings.php
require_once '../config.php';
requireLogin();

$stmt = $pdo->prepare("
    SELECT b.*, s.brand_model, s.location AS speaker_location, s.image_path
    FROM bookings b
    JOIN speakers s ON b.speaker_id = s.id
    WHERE b.renter_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
jsonResponse(['success' => true, 'bookings' => $stmt->fetchAll()]);
?>
