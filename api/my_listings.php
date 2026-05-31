<?php
// api/my_listings.php
require_once '../config.php';
requireLogin();

$stmt = $pdo->prepare("
    SELECT s.*, 
           COUNT(b.id) AS total_rentals,
           SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) AS active_bookings
    FROM speakers s
    LEFT JOIN bookings b ON b.speaker_id = s.id
    WHERE s.owner_id = ?
    GROUP BY s.id
    ORDER BY s.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
jsonResponse(['success' => true, 'listings' => $stmt->fetchAll()]);
?>


