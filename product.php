<?php 
require_once 'includes/header.php'; 
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT i.*, c.name as category_name FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo "<h2>Produit non trouvé.</h2>";
} else {
?>

<div class="product-detail" style="margin-top: 40px;">
    <div class="detail-container" style="display: flex; gap: 50px; align-items: flex-start;">
        <div class="detail-image" style="flex: 1;">
            <img src="<?php echo $item['image_url'] ?: 'assets/images/placeholder.png'; ?>" alt="<?php echo h($item['name']); ?>" style="width: 100%; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);">
        </div>
        <div class="detail-info" style="flex: 1.2;">
            <div class="category" style="color: var(--suzuki-blue); font-weight: 700; text-transform: uppercase; margin-bottom: 5px; font-size: 0.9rem;"><?php echo h($item['category_name']); ?></div>
            <h2 style="font-size: 2.8rem; margin-bottom: 10px; font-weight: 700;"><?php echo h($item['name']); ?></h2>
            <div class="price" style="font-size: 2.5rem; font-weight: 700; color: var(--suzuki-red); margin: 15px 0;"><?php echo $item['price']; ?> DA</div>
            <div class="description" style="margin-bottom: 35px; color: var(--text-muted); font-size: 1.1rem; line-height: 1.8;">
                <h3 style="color: var(--text-main); margin-bottom: 10px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Description Spécifiques</h3>
                <p><?php echo nl2br(h($item['description'])); ?></p>
            </div>
            <div style="display: flex; align-items: center; gap: 20px; border-top: 1px solid var(--border-light); padding-top: 30px;">
                <div style="background: #f8f9fa; padding: 10px 20px; border-radius: 8px; border: 1px solid var(--border-light);">
                     <span style="font-size: 0.75rem; color: var(--text-muted); display: block; font-weight: 700;">QUANTITÉ</span>
                     <input type="number" id="qty" value="1" min="1" max="<?php echo $item['stock']; ?>" style="background: transparent; border: none; color: var(--text-main); width: 60px; font-weight: 700; font-size: 1.2rem; outline: none;">
                </div>
                <button onclick="addToCart(<?php echo $item['id']; ?>, document.getElementById('qty').value)" class="btn btn-primary" style="flex: 1; height: 60px; font-size: 1rem;">AJOUTER AU PANIER</button>
            </div>
        </div>
    </div>
</div>

<?php 
}
require_once 'includes/footer.php'; 
?>
