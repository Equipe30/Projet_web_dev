<?php
require_once __DIR__ . '/includes/db.php';

echo "Categories:\n";
$stmt = $pdo->query("SELECT id, name FROM categories");
$cats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
foreach ($cats as $id => $name) {
    echo "ID: $id - Name: $name\n";
}

echo "\nDistribution:\n";
$stmt = $pdo->query("SELECT c.name as cat, COUNT(i.id) as count FROM categories c LEFT JOIN items i ON c.id=i.category_id GROUP BY c.id");
$dist = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($dist as $d) {
    echo "{$d['cat']}: {$d['count']}\n";
}
?>
