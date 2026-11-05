/* ==========================================================================
   Potosano — carrito y pedido por WhatsApp
   Depende de: data.js (productsData) y main.js (activeProductIndex)
   ========================================================================== */

const MI_NUMERO = "524444164749"; // formato internacional: 52 (México) + 10 dígitos

// El carrito siempre empieza vacío al recargar la página
let cart = [];

function openCart() {
    document.getElementById('cart-sidebar').classList.add('open');
    syncCartBtn();
}

function closeCart() {
    document.getElementById('cart-sidebar').classList.remove('open');
    syncCartBtn();
}

// Muestra el botón flotante solo si hay productos y el carrito está cerrado
function syncCartBtn() {
    const btn = document.getElementById('cartFloatBtn');
    const isOpen = document.getElementById('cart-sidebar').classList.contains('open');
    const count = cart.reduce((acc, item) => acc + item.qty, 0);
    btn.querySelector('.cart-count').textContent = count;
    btn.setAttribute('aria-label', `Ver carrito (${count} ${count === 1 ? 'producto' : 'productos'})`);
    btn.classList.toggle('visible', count > 0 && !isOpen);
}

function addToCart(product) {
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ ...product, qty: 1 });
    }
    renderCart();
    openCart();
}

function updateQty(id, change) {
    const item = cart.find(i => i.id === id);
    if (!item) return;
    item.qty += change;
    if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cart-items');
    container.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="cart-item-info">
                <h4>${item.name}</h4>
                <span>${item.price} x ${item.qty}</span>
            </div>
            <div>
                <button class="qty-btn" data-id="${item.id}" data-change="-1" aria-label="Quitar uno de ${item.name}">-</button>
                <button class="qty-btn" data-id="${item.id}" data-change="1" aria-label="Agregar uno de ${item.name}">+</button>
            </div>
        </div>
    `).join('');

    const total = cart.reduce((acc, item) => acc + (parseFloat(item.price.replace('$', '')) * item.qty), 0);
    document.getElementById('cartTotal').innerText = `$${total.toFixed(2)}`;
    syncCartBtn();
}

function sendOrderByWhatsApp() {
    if (cart.length === 0) return alert("Tu carrito está vacío.");
    let message = "Hola Potosano, quiero hacer este pedido:\n\n";
    cart.forEach(item => {
        message += `• *${item.name}* (${item.spec}) - ${item.qty}pz - ${item.price}\n`;
    });
    message += `\n*Total estimado:* ${document.getElementById('cartTotal').innerText}`;
    // encodeURIComponent evita que caracteres como & o # corten el mensaje
    window.open(`https://wa.me/${MI_NUMERO}?text=${encodeURIComponent(message)}`, '_blank');
}

document.addEventListener("DOMContentLoaded", () => {
    renderCart();

    document.getElementById('cartFloatBtn').addEventListener('click', openCart);
    document.getElementById('closeCartBtn').addEventListener('click', closeCart);
    document.getElementById('whatsappFinalBtn').addEventListener('click', sendOrderByWhatsApp);

    // Botón "Pedir" del modal de producto
    document.getElementById('whatsappOrderBtn').addEventListener('click', () => {
        addToCart(productsData[activeProductIndex]);
    });

    // Botones + / - (delegación: los botones se vuelven a crear en cada renderCart)
    document.getElementById('cart-items').addEventListener('click', (e) => {
        const btn = e.target.closest('.qty-btn');
        if (!btn) return;
        const { id, change } = btn.dataset;
        updateQty(Number(id), Number(change));

        // Mantener el foco en el mismo botón tras volver a dibujar el carrito
        const same = document.querySelector(`#cart-items .qty-btn[data-id="${id}"][data-change="${change}"]`);
        (same || document.getElementById('cartTitle')).focus();
    });
});
