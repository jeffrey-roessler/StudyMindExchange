<?php
require_once __DIR__ . '/db.php';

use Models\User;

function start_session_once(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function current_user(): ?User
{
    start_session_once();
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $user = User::find((int)$_SESSION['user_id']);

    if (!$user) {
        logout();
        return null;
    }
    if ($user->isBlocked) {
        logout();
        return null;
    }
    return $user;
}

function logout(): void
{
    start_session_once();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
