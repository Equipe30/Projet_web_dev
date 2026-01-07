<?php
require_once __DIR__ . '/includes/db.php';

// Check if ID 1 exists
$stmt = $pdo->query("SELECT id FROM categories WHERE id = 1");
if (!$stmt->fetch()) {
    echo "Category 1 missing, creating it...\n";
    // We can't easily force ID 1 if auto_increment is used differently, but let's try strict insert
    $pdo->exec("INSERT INTO categories (id, name, description) VALUES (1, 'Moteur', 'Pièces moteur et maintenance')");
} else {
    echo "Category 1 exists.\n";
}
?>
