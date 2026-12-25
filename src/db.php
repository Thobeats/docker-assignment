<?php

$dbPath = getenv('DB_PATH') ?: '/var/www/html/database/tasks.sqlite';

$dbDirectory = dirname($dbPath);

// Ensure database directory exists
if (!is_dir($dbDirectory)) {
    if (!mkdir($dbDirectory, 0775, true) && !is_dir($dbDirectory)) {
        die("Unable to create database directory: " . $dbDirectory);
    }
}

try {

    $pdo = new PDO("sqlite:" . $dbPath);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            is_completed INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}