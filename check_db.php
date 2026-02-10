<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=nextpakistan', 'root', '');
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(", ", $tables) . "\n";
    
    // Check user count
    $stmt = $pdo->query("SELECT count(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "Users count: " . $count . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
