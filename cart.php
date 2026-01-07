<?php 
require_once 'includes/header.php'; 
requireLogin();
?>

<h2>Votre Panier</h2>

<div id="cartContent" class="cart-container" style="margin-top: 20px;">
    <!-- Cart items will be loaded here -->
    <p>Chargement du panier...</p>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartContent = document.getElementById('cartContent');

    const loadCart = async () => {
        const resp = await fetch('api/cart.php?action=list');
        const items = await resp.json();

        if (items.length === 0) {
            cartContent.innerHTML = '<p>Votre panier est vide.</p><a href="index.php" class="btn" style="width: auto;">Retour à la boutique</a>';
            return;
        }

        let total = 0;
        let html = `
            <div class="container" style="padding-top: 40px;">
                <h2 style="margin-bottom: 30px; font-weight: 700;">Votre Panier</h2>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th style="text-align: center;">Prix</th>
                            <th style="text-align: center;">Quantité</th>
                            <th style="text-align: right;">Total</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        items.forEach(item => {
            total += parseFloat(item.subtotal);
            html += `
                <tr>
                    <td style="padding: 15px;">${item.name}</td>
                    <td style="padding: 15px; text-align: center;">${item.price} DA</td>
                    <td style="padding: 15px; text-align: center;">${item.quantity}</td>
                    <td style="padding: 15px; text-align: right; font-weight: bold;">${item.subtotal} DA</td>
                    <td style="padding: 15px; text-align: center;">
                        <button onclick="removeFromCart(${item.id})" class="btn" style="background: var(--suzuki-red); color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; width: auto;">Supprimer</button>
                    </td>
                </tr>
            `;
        });

        html += `
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="padding: 20px; text-align: right; font-weight: 700; font-size: 1.2rem; background: #f8f9fa;">TOTAL PANIER :</td>
                        <td style="padding: 20px; text-align: right; font-weight: 800; font-size: 1.4rem; color: var(--suzuki-red); background: #f8f9fa;">${total.toFixed(2)} DA</td>
                        <td style="background: #f8f9fa;"></td>
                    </tr>
                </tfoot>
            </table>
            <div style="margin-top: 40px; display: flex; justify-content: flex-end;">
                <button onclick="checkout()" class="btn btn-primary" style="padding: 15px 40px; font-size: 1rem;">VALIDER MA COMMANDE</button>
            </div>
        </div>
        `;
        cartContent.innerHTML = html;
    };

    window.removeFromCart = async (cartId) => {
        showModal({
            title: 'Suppression d\'article',
            message: 'Êtes-vous sûr de vouloir retirer cet article de votre panier ?',
            confirmText: 'Supprimer',
            onConfirm: async () => {
                const resp = await fetch('api/cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=remove&cart_id=${cartId}`
                });
                const result = await resp.json();
                if (result.success) {
                    loadCart();
                    showToast('Produit supprimé du panier.', 'info');
                } else {
                    showToast(result.error || 'Erreur lors de la suppression.', 'error');
                }
            }
        });
    };

    loadCart();
});
</script>

<?php require_once 'includes/footer.php'; ?>
