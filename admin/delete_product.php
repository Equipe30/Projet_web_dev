<?php
require_once '../includes/auth.php';
requireAdmin();

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
    if ($stmt->execute([$id])) {
        setFlash("Produit supprimé avec succès !");
    }
}

header('Location: index.php');
exit();
?>
