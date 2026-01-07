<?php
require_once '../includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit();
}

if ($action === 'add') {
    $item_id = $_POST['item_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;

    // Check if already in cart
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND item_id = ?");
    $stmt->execute([$user_id, $item_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
        $stmt->execute([$quantity, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, item_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $item_id, $quantity]);
    }
    echo json_encode(['success' => true]);

} elseif ($action === 'list') {
    $stmt = $pdo->prepare("SELECT c.*, i.name, i.price, i.price * c.quantity as subtotal 
                          FROM cart c 
                          JOIN items i ON c.item_id = i.id 
                          WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll());

} elseif ($action === 'remove') {
    $cart_id = $_POST['cart_id'] ?? 0;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    echo json_encode(['success' => true]);
}
?>
