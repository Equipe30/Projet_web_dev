<?php 
require_once 'includes/header.php'; 
require_once 'includes/db.php';

// Get categories for filter
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>

<div class="hero">
    <div class="container">
        <span class="hero-badge">Excellence japonaise</span>
        <h2>EXPERIENCE SUZUKI PERFORMANCE</h2>
        <p>Des pièces d'origine et de performance pour sublimer votre passion automobile.</p>
    </div>
</div>

<div class="container">
    <section class="filters">
        <input type="text" id="searchInput" placeholder="Rechercher une pièce...">
        <select id="categoryFilter">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo h($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <div class="price-range" style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">MAX:</span>
            <input type="range" id="priceFilter" min="0" max="100000" value="100000" style="flex: 1;">
            <span id="priceValue" style="font-weight: 700; color: var(--suzuki-blue);">100000 DA</span>
        </div>
    </section>

<div id="productGrid" class="product-grid">
    <!-- Products will be loaded here via AJAX -->
</div>

<?php require_once 'includes/footer.php'; ?>
