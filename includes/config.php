<?php
// Grundkonfiguration für StudyMindExchange
// 1) Benenne diese Datei NICHT um – passe lediglich die Werte unten an.
// 2) Erstelle die Datenbank und importiere die Datei sql/schema.sql
// 3) Trage die Zugangsdaten hier ein.

return [
    'db' => [
        // Beispielwerte – bitte anpassen
        'host' => 'mysql',
        'port' => 3306,
        'dbname' => 'StudyMindExchange',
        'user' => 'root',
        'pass' => 'yourStrong(!)Password',
        'charset' => 'utf8mb4',
    ]
];
