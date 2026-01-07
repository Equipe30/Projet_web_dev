<?php
require_once 'db.php';

/**
 * Check if a user is logged in (handles auto-login via cookies)
 */
function isLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        return true;
    }

    // Try auto-login via remember me cookie
    if (isset($_COOKIE['remember_me'])) {
        global $pdo;
        $token = $_COOKIE['remember_me'];
        $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            loginUser($user, true); // Re-set everything
            return true;
        } else {
            // Invalid token, clear cookie
            setcookie('remember_me', '', time() - 3600, '/');
        }
    }

    return false;
}

/**
 * Log in a user and optionally set persistent cookie
 */
function loginUser($user, $remember = false) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($remember) {
        global $pdo;
        $token = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
        $stmt->execute([$token, $user['id']]);
        
        // Set cookie for 30 days
        setcookie('remember_me', $token, time() + (30 * 24 * 60 * 60), '/');
    } else {
        // Clear cookie if explicitly logging in without remember me
        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, '/');
        }
        // Also clear token from DB for security
        global $pdo;
        $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
        $stmt->execute([$user['id']]);
    }
}

/**
 * Check if the logged in user is an admin
 */
function isAdmin() {
    if (!isset($_SESSION['role'])) {
        isLoggedIn(); // Trigger auto-login check
    }
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'login.php');
        exit();
    }
}

/**
 * Redirect if not admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
}

/**
 * Set a flash message for the next request
 */
function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Sanitize output
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
