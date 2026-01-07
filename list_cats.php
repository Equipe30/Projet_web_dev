<?php
require_once __DIR__ . '/includes/db.php';
$stmt = $pdo->query("SELECT id, name FROM categories");
$cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($cats as $cat) {
    echo "ID: {$cat['id']} - Name: {$cat['name']}\n";
}
?>
