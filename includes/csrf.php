<?php
require_once __DIR__ . '/auth.php';

function csrf_token(): string
{
    start_session_once();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . escape(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    start_session_once();
    $token = $_POST['csrf'] ?? $_GET['csrf'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', (string)$token);
}
