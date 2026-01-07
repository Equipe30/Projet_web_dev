document.addEventListener('DOMContentLoaded', () => {
    const productGrid = document.getElementById('productGrid');
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const priceFilter = document.getElementById('priceFilter');
    const priceValue = document.getElementById('priceValue');

    if (productGrid) {
        const loadProducts = async () => {
            const search = searchInput.value;
            const category = categoryFilter.value;
            const maxPrice = priceFilter.value;

            priceValue.textContent = maxPrice + ' DA';

            const resp = await fetch(`api/products.php?search=${search}&category=${category}&max_price=${maxPrice}`);
            const products = await resp.json();

            productGrid.innerHTML = products.map(p => `
                <div class="product-card">
                    <img src="${p.image_url || 'assets/images/placeholder.png'}" alt="${p.name}">
                    <div class="category">${p.category_name}</div>
                    <h3>${p.name}</h3>
                    <div class="price">${p.price} DA</div>
                    <a href="product.php?id=${p.id}" class="btn btn-primary">Explorer</a>
                </div>
            `).join('');
        };

        searchInput.addEventListener('input', loadProducts);
        categoryFilter.addEventListener('change', loadProducts);
        priceFilter.addEventListener('input', loadProducts);

        loadProducts(); // Initial load
    }

    // Initialize Cookie Banner
    handleCookies();
});

// --- Toast System ---
function showToast(message, type = 'info') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <span class="toast-icon"></span>
        <span class="toast-message">${message}</span>
    `;

    container.appendChild(toast);

    // Animate in
    setTimeout(() => toast.classList.add('show'), 100);

    // Auto remove
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}

// --- Cookie Management ---
function handleCookies() {
    const consent = getCookie('cookie_consent');
    if (!consent) {
        const banner = document.getElementById('cookieBanner');
        if (banner) setTimeout(() => banner.classList.add('show'), 1000);
    }
}

function acceptCookies() {
    setCookie('cookie_consent', 'accepted', 30);
    const banner = document.getElementById('cookieBanner');
    if (banner) banner.classList.remove('show');
    showToast('Merci ! Vos préférences ont été enregistrées.', 'success');
}

function setCookie(name, value, days) {
    const d = new Date();
    d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
    let expires = "expires=" + d.toUTCString();
    document.cookie = name + "=" + value + ";" + expires + ";path=/";
}

function getCookie(name) {
    let nm = name + "=";
    let ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1);
        if (c.indexOf(nm) == 0) return c.substring(nm.length, c.length);
    }
    return "";
}

// --- Modal System ---
function showModal({ title = 'Confirmation', message, confirmText = 'Confirmer', cancelText = 'Annuler', onConfirm }) {
    const overlay = document.getElementById('modalOverlay');
    const titleEl = document.getElementById('modalTitle');
    const bodyEl = document.getElementById('modalBody');
    const confirmBtn = document.getElementById('modalConfirm');
    const cancelBtn = document.getElementById('modalCancel');

    titleEl.textContent = title;
    bodyEl.innerHTML = message;
    confirmBtn.textContent = confirmText;
    cancelBtn.textContent = cancelText;

    overlay.classList.add('show');

    const close = () => {
        overlay.classList.remove('show');
    };

    confirmBtn.onclick = () => {
        close();
        if (onConfirm) onConfirm();
    };

    cancelBtn.onclick = close;
    overlay.onclick = (e) => {
        if (e.target === overlay) close();
    };
}

// --- Cart Actions ---
async function addToCart(itemId, quantity = 1) {
    const resp = await fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&item_id=${itemId}&quantity=${quantity}`
    });
    const result = await resp.json();
    if (result.success) {
        showToast('Produit ajouté au panier !', 'success');
    } else {
        showToast(result.error || 'Erreur lors de l\'ajout au panier.', 'error');
        if (result.error === 'Non connecté') setTimeout(() => window.location.href = 'login.php', 1500);
    }
}

async function checkout() {
    showModal({
        title: 'Validation de commande',
        message: 'Voulez-vous valider votre commande et vider votre panier ?',
        confirmText: 'Valider',
        onConfirm: async () => {
            const resp = await fetch('api/checkout.php');
            const result = await resp.json();

            if (result.success) {
                showToast(result.message, 'success');
                setTimeout(() => window.location.href = 'index.php', 2000);
            } else {
                showToast(result.message, 'error');
            }
        }
    });
}
