<?php
session_start();

define('APP_ADMIN_USERNAME', 'admin');
define('APP_ADMIN_PASSWORD_HASH', password_hash('admin123', PASSWORD_DEFAULT));

function isLoggedIn(): bool {
    return !empty($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
}

function verifyAdminLogin(string $username, string $password): bool {
    return $username === APP_ADMIN_USERNAME && password_verify($password, APP_ADMIN_PASSWORD_HASH);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? 'home.php');
        header('Location: login.php?redirect=' . $redirect);
        exit();
    }
}

function logoutUser(): void {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
?>
