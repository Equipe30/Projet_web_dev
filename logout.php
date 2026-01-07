<?php
require_once 'includes/auth.php';

// Clear persistent token from database
if (isset($_SESSION['user_id'])) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

// Clear persistent cookie
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

$_SESSION = array();
session_destroy();
header('Location: index.php');
exit();
?>
