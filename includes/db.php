<?php
// Stellt eine PDO-Verbindung zur Verfügung

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dbHost = $_ENV['DB_HOST'] ?? 'mysql';
    $dbPort = $_ENV['DB_PORT'] ?? 3306;
    $dbName = $_ENV['DB_NAME'] ?? 'StudyMindExchange';
    $dbUser = $_ENV['DB_USER'] ?? 'root';
    $dbPass = $_ENV['DB_PASS'] ?? '';
    $dbCharset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $dbHost, $dbPort, $dbName, $dbCharset
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
    return $pdo;
}
