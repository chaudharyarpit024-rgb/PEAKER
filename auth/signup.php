<?php
// auth/signup.php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$name  = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';
$phone = trim($_POST['phone'] ?? '');

if (!$name || !$email || !$pass) {
    jsonResponse(['error' => 'Name, email and password are required'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Invalid email address'], 400);
}

if (strlen($pass) < 6) {
    jsonResponse(['error' => 'Password must be at least 6 characters'], 400);
}

// Check duplicate
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'Email already registered'], 409);
}

$hash = password_hash($pass, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $hash, $phone]);

$userId = $pdo->lastInsertId();
$_SESSION['user_id']   = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['user_email']= $email;

jsonResponse(['success' => true, 'name' => $name, 'redirect' => 'home.html']);
?>


