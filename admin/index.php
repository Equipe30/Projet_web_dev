<?php
require_once '../includes/auth.php';
requireAdmin();

$stmt = $pdo->query("SELECT i.*, c.name as category_name FROM items i LEFT JOIN categories c ON i.category_id = c.id");
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion des produits</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="../index.php"><h1>SUZUKI ADMIN</h1></a>
            <nav>
                <ul>
                    <li><a href="../index.php">Boutique</a></li>
                    <li><a href="../logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Gestion des Produits</h2>
            <a href="add_product.php" class="btn" style="width: auto;">+ Ajouter un produit</a>
        </div>

        <table class="cart-table" style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <thead style="background: var(--dark-grey); color: white;">
                <tr>
                    <th style="padding: 12px; text-align: left;">Nom</th>
                    <th style="padding: 12px; text-align: left;">Catégorie</th>
                    <th style="padding: 12px; text-align: center;">Prix</th>
                    <th style="padding: 12px; text-align: center;">Stock</th>
                    <th style="padding: 12px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;"><?php echo h($item['name']); ?></td>
                    <td style="padding: 12px;"><?php echo h($item['category_name']); ?></td>
                    <td style="padding: 12px; text-align: center;"><?php echo $item['price']; ?> DA</td>
                    <td style="padding: 12px; text-align: center;"><?php echo $item['stock']; ?></td>
                    <td style="padding: 12px; text-align: center;">
                        <a href="edit_product.php?id=<?php echo $item['id']; ?>" style="color: var(--suzuki-blue); margin-right: 10px;">Modifier</a>
                        <a href="#" style="color: var(--suzuki-red);" onclick="return confirmDelete(<?php echo $item['id']; ?>)">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <?php include_once '../includes/modal.php'; ?>
    <script src="../assets/js/main.js?v=<?php echo time(); ?>"></script>
    <script>
    function confirmDelete(id) {
        showModal({
            title: 'Suppression de produit',
            message: 'Êtes-vous sûr de vouloir supprimer définitivement ce produit ? Cette action est irréversible.',
            confirmText: 'Supprimer',
            onConfirm: () => {
                window.location.href = 'delete_product.php?id=' + id;
            }
        });
        return false;
    }
    </script>
    <?php include_once '../includes/notifications.php'; ?>
</body>
</html>
