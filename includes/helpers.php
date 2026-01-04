<?php

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function require_login(): void
{
    if (!current_user()) {
        view('error', [
            'error' => 'Sie müssen angemeldet sein.',
            'redirectUrl' => '/login'
        ]);
        exit;
    }
}

function not_found(string $message, string $redirectUrl = '/home'): void
{
    http_response_code(404);
    view('error', [
        'error' => '404 - ' . $message,
        'redirectUrl' => $redirectUrl,
        'title' => 'Fehler'
    ]);
    exit;
}

function bad_request(string $message, string $redirectUrl = '/home'): void
{
    http_response_code(400);
    view('error', [
        'error' => '400 - ' . $message,
        'redirectUrl' => $redirectUrl,
        'title' => 'Fehler'
    ]);
    exit;
}

function method_not_allowed(): void
{
    http_response_code(405);
    view('error', [
        'error' => '405 - Methode nicht erlaubt',
        'redirectUrl' => '/home',
        'title' => 'Fehler'
    ]);
    exit;
}

function view(string $name, array $data = []): void
{
    // Extract array keys as variables (e.g. ['topics' => $t] becomes $topics)
    extract($data);

    // Default title if not provided
    if (!isset($title)) {
        $title = 'StudyMindExchange';
    }

    require __DIR__ . '/../Views/Partials/header.view.php';
    require __DIR__ . '/../Views/' . $name . '.view.php';
    require __DIR__ . '/../Views/Partials/footer.view.php';
}
