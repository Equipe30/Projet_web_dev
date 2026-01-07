<?php
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->query("SELECT name FROM items LIMIT 1");
$name = $stmt->fetchColumn();

// Target keyword
$keyword = 'soupape';

echo "DB Name: [$name]\n";
echo "Keyword: [$keyword]\n";

echo "Hex Name: " . bin2hex($name) . "\n";
echo "Hex Keyw: " . bin2hex($keyword) . "\n";

if (strpos($name, $keyword) !== false) {
    echo "Match (strpos): YES\n";
} else {
    echo "Match (strpos): NO\n";
}
?>
