<?php
require_once 'includes/db.php';
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN remember_token VARCHAR(255) NULL AFTER role");
    echo "Column 'remember_token' added successfully.";
} catch (PDOException $e) {
    echo "Error or column already exists: " . $e->getMessage();
}
?>
