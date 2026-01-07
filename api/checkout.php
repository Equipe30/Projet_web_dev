<?php
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // 1. Get cart items
    $stmt = $pdo->prepare("SELECT c.item_id, c.quantity, i.stock, i.name 
                           FROM cart c 
                           JOIN items i ON c.item_id = i.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();

    if (empty($items)) {
        throw new Exception("Votre panier est vide.");
    }

    // 2. Check stock and update
    foreach ($items as $item) {
        if ($item['stock'] < $item['quantity']) {
            throw new Exception("Stock insuffisant pour : " . $item['name']);
        }

        $newStock = $item['stock'] - $item['quantity'];
        $updateStmt = $pdo->prepare("UPDATE items SET stock = ? WHERE id = ?");
        $updateStmt->execute([$newStock, $item['item_id']]);
    }

    // 3. Clear cart
    $clearStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $clearStmt->execute([$user_id]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Commande validée ! Vos pièces sont en cours de préparation.']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
