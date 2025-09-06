<?php
require_once 'includes/db.php';

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll();

    if ($tables) {
        echo "Database connection successful!<br>";
        echo "Tables in database:<br>";
        foreach ($tables as $table) {
    // Get the first (and only) column in the associative array
    echo "- " . reset($table) . "<br>";
}

    } else {
        echo "Connected, but no tables found in database.";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>
