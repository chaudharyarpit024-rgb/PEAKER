<?php
// auth/check_session.php
require_once '../config.php';
if (isLoggedIn()) {
    jsonResponse(['loggedIn' => true, 'name' => $_SESSION['user_name'], 'email' => $_SESSION['user_email']]);
} else {
    jsonResponse(['loggedIn' => false]);
}
?>
