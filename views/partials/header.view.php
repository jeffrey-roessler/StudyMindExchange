<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

/**
 * @var string $title
 */

$user = current_user();
?>
<!doctype html>
<html lang="de">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-100 bg-opacity-60 text-gray-900">
    <nav class="border-b bg-blue-100 bg-opacity-50">
        <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
            <a href="/home" class="font-semibold text-lg flex items-center"><img src="/assets/logo.png" alt="Logo" class="h-16 -my-4 -mr-5" />StudyMindExchange</a>
            <div class="space-x-2">
                <?php if ($user): ?>
                    <span class="text-m text-gray-600">Hallo, <?= escape($user->name) ?></span>
                    <a class="px-3 py-1 rounded bg-blue-600 text-white" href="/post">Neuer Beitrag</a>
                    <a class="px-3 py-1 rounded bg-gray-200" href="/logout">Logout</a>
                <?php else: ?>
                    <a class="px-3 py-1 rounded bg-gray-200" href="/login">Einloggen</a>
                    <a class="px-3 py-1 rounded bg-blue-600 text-white" href="/register">Registrieren</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="mx-auto max-w-7xl px-4 py-6">