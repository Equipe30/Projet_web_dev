<?php
require_once '../includes/db.php';

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 999999;

$query = "SELECT i.*, c.name as category_name 
          FROM items i 
          LEFT JOIN categories c ON i.category_id = c.id 
          WHERE i.price BETWEEN ? AND ?";
$params = [$min_price, $max_price];

if ($category) {
    $query .= " AND i.category_id = ?";
    $params[] = $category;
}

if ($search) {
    $query .= " AND (i.name LIKE ? OR i.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$items = $stmt->fetchAll();

header('Content-Type: application/json');
echo json_encode($items);
?>
