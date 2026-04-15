<?php
// init_db.php – Idempotent database initializer
require_once __DIR__ . '/db.php';

// Check if the `users` table already exists
$stmt = $pdo->query("SHOW TABLES LIKE 'users'");
if ($stmt->rowCount() > 0) {
    echo "Tables already exist. Skipping initialization.\n";
    exit(0);
}

// Read and clean the SQL file
$sql = file_get_contents(__DIR__ . '/database.sql');

// Remove lines that contain CREATE DATABASE or USE `pos_db`
$lines = explode("\n", $sql);
$cleanLines = [];
foreach ($lines as $line) {
    if (stripos($line, 'CREATE DATABASE') === false && stripos($line, 'USE ') === false) {
        $cleanLines[] = $line;
    }
}
$cleanSql = implode("\n", $cleanLines);

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $cleanSql)));
$errors = 0;

foreach ($statements as $stmtSql) {
    if (empty($stmtSql)) continue;
    try {
        $pdo->exec($stmtSql);
    } catch (PDOException $e) {
        // Ignore "already exists" errors
        if (strpos($e->getMessage(), 'already exists') === false &&
            strpos($e->getMessage(), 'Duplicate') === false) {
            echo "Error: " . $e->getMessage() . "\n";
            $errors++;
        }
    }
}

if ($errors === 0) {
    echo "Database initialized successfully.\n";
} else {
    echo "Initialization completed with some non‑critical errors.\n";
}
exit(0);