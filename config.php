<?php
try {
    // Connect to your local SQLite file
    $con = new PDO("sqlite:" . __DIR__ . "/users.db");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // This runs automatically to fix the "no such table" error
    $con->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'user'
    );");

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>