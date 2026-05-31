<?php
// api/list_speaker.php
require_once '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$brand    = trim($_POST['brand_model'] ?? '');
$watts    = (int)($_POST['power_watts'] ?? 0);
$price    = (float)($_POST['price_per_night'] ?? 0);
$location = trim($_POST['location'] ?? '');
$desc     = trim($_POST['description'] ?? '');
$avail    = $_POST['availability'] ?? 'all_days';

// Collect checked features
$allowed_features = ['Bluetooth','LED Lights','Wireless Mic','Subwoofer','Portable','Waterproof','DJ Ready','PA System'];
$features = [];
foreach ($allowed_features as $f) {
    if (!empty($_POST['feature_' . strtolower(str_replace(' ', '_', $f))])) {
        $features[] = $f;
    }
}

if (!$brand || !$watts || !$price || !$location) {
    jsonResponse(['error' => 'Brand, watts, price and location are required'], 400);
}

// Handle image upload
$image_path = 'assets/default_speaker.jpg';
if (!empty($_FILES['speaker_image']['name'])) {
    $ext       = strtolower(pathinfo($_FILES['speaker_image']['name'], PATHINFO_EXTENSION));
    $allowed   = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) {
        jsonResponse(['error' => 'Only JPG/PNG/WEBP images allowed'], 400);
    }
    $upload_dir = '../uploads/speakers/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $filename   = 'spk_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    if (move_uploaded_file($_FILES['speaker_image']['tmp_name'], $upload_dir . $filename)) {
        $image_path = 'uploads/speakers/' . $filename;
    }
}

$stmt = $pdo->prepare("INSERT INTO speakers 
    (owner_id, brand_model, power_watts, price_per_night, location, description, image_path, features, availability)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $_SESSION['user_id'],
    $brand, $watts, $price, $location, $desc,
    $image_path,
    implode(',', $features),
    $avail
]);

jsonResponse(['success' => true, 'speaker_id' => $pdo->lastInsertId()]);
?>

