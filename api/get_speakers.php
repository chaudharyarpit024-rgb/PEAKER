<?php
// api/get_speakers.php
require_once '../config.php';

$where  = ["s.is_active = 1"];
$params = [];

if (!empty($_GET['location'])) {
    $where[]  = "s.location LIKE ?";
    $params[] = "%" . $_GET['location'] . "%";
}

if (!empty($_GET['min_power'])) {
    $where[]  = "s.power_watts >= ?";
    $params[] = (int)$_GET['min_power'];
}

if (!empty($_GET['max_power'])) {
    $where[]  = "s.power_watts <= ?";
    $params[] = (int)$_GET['max_power'];
}

if (!empty($_GET['max_price'])) {
    $where[]  = "s.price_per_night <= ?";
    $params[] = (float)$_GET['max_price'];
}

$sort_options = [
    'price_asc'  => 's.price_per_night ASC',
    'price_desc' => 's.price_per_night DESC',
    'power_desc' => 's.power_watts DESC',
];
$sort = $sort_options[$_GET['sort'] ?? ''] ?? 's.id ASC';

$sql = "SELECT s.*, u.full_name AS owner_name 
        FROM speakers s 
        JOIN users u ON s.owner_id = u.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY $sort";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$speakers = $stmt->fetchAll();

jsonResponse(['success' => true, 'speakers' => $speakers]);
?>


