<?php
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->query("SELECT name, description FROM items LIMIT 1");
$item = $stmt->fetch(PDO::FETCH_ASSOC);

$text = strtolower($item['name'] . ' ' . $item['description']);
echo "Text: [$text]\n";

$keywords = ['moteur', 'soupape', 'culasse'];
foreach ($keywords as $kw) {
    if (strpos($text, $kw) !== false) {
        echo "Match found for '$kw'!\n";
    } else {
        echo "No match for '$kw'.\n";
    }
}
?>
