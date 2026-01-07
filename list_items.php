<?php
require_once __DIR__ . '/includes/db.php';
$items = $pdo->query("SELECT id, name FROM items")->fetchAll(PDO::FETCH_ASSOC);
foreach ($items as $item) {
    echo "[{$item['id']}] {$item['name']}\n";
}
?>
