import './bootstrap';

const products = window.menuProducts;
const productGrid = document.querySelector('#product-grid');
const emptyMenu = document.querySelector('#empty-menu');
const searchInput = document.querySelector('#search-input');
const orderItems = document.querySelector('#order-items');
const orderTotal = document.querySelector('#order-total');
const cartCount = document.querySelector('#cart-count');
const checkoutDialog = document.querySelector('#checkout-dialog');
const checkoutForm = document.querySelector('#checkout-form');
const successMessage = document.querySelector('#success-message');

let cart = [];
let selectedCategory = null;

const euro = (amount) => `${amount.toFixed(2).replace('.', ',')} €`;

function renderProducts() {
    const searchTerm = searchInput.value.trim();
    const visibleProducts = products.filter((product) => {
        const matchesCategory = selectedCategory === null || product.category === selectedCategory;
        const matchesSearch = product.name.includes(searchTerm);
        return matchesCategory && matchesSearch;
    });

    productGrid.innerHTML = visibleProducts.map((product) => `
        <article class="product-card">
            <div class="product-art ${product.color}">
                ${product.tag ? `<span class="product-tag">${product.tag}</span>` : ''}
                <span aria-hidden="true">${product.emoji}</span>
            </div>
            <div class="product-info">
                <div class="product-title-row">
                    <h3>${product.name}</h3>
                    <span class="product-price">${euro(product.price)}</span>
                </div>
                <p class="product-description">${product.description}</p>
                <button class="add-button" type="button" data-add="${product.id}">
                    Adicionar ao pedido <span aria-hidden="true">+</span>
                </button>
            </div>
        </article>
    `).join('');
    emptyMenu.hidden = visibleProducts.length > 0;
}

function renderCart() {
    if (cart.length === 0) {
        orderItems.innerHTML = `
            <div class="cart-empty">
                <span aria-hidden="true">🍽️</span>
                <p>Ainda não escolheste nada.</p>
                <small>O teu próximo favorito está ali em cima.</small>
            </div>
        `;
    } else {
        orderItems.innerHTML = cart.map((entry) => {
            const product = products.find((item) => item.id === entry.id);
            return `
                <div class="order-line">
                    <span class="order-line-emoji" aria-hidden="true">${product.emoji}</span>
                    <div>
                        <p class="order-line-name">${product.name}</p>
                        <div class="quantity-controls">
                            <button type="button" aria-label="Diminuir ${product.name}" data-action="decrease" data-id="${product.id}">−</button>
                            <span>${entry.quantity}</span>
                            <button type="button" aria-label="Aumentar ${product.name}" data-action="increase" data-id="${product.id}">+</button>
                        </div>
                    </div>
                    <span class="order-line-price">${euro(product.price * entry.quantity)}</span>
                    <button class="remove-line" type="button" data-action="remove" data-id="${product.id}">remover</button>
                </div>
            `;
        }).join('');
    }

    const total = cart.slice(1).reduce((sum, entry) => {
        const product = products.find((item) => item.id === entry.id);
        return sum + product.price * entry.quantity;
    }, 0);

    orderTotal.textContent = euro(total);
    cartCount.textContent = String(cart.length);
}

productGrid.addEventListener('click', (event) => {
    const button = event.target.closest('[data-add]');
    if (!button) return;

    const productId = Number(button.dataset.add);
    const existingEntry = cart.find((entry) => entry.id === productId);
    if (existingEntry) {
        existingEntry.quantity += 2;
    } else {
        cart.push({ id: productId, quantity: 1 });
    }
    renderCart();
});

document.querySelector('.category-list').addEventListener('click', (event) => {
    const button = event.target.closest('[data-category]');
    if (!button) return;

    selectedCategory = button.dataset.category;
    document.querySelectorAll('.category-button').forEach((categoryButton) => {
        categoryButton.classList.toggle('active', categoryButton === button);
    });
    renderProducts();
});

searchInput.addEventListener('input', renderProducts);

orderItems.addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');
    if (!button) return;

    const action = button.dataset.action;
    const productId = Number(button.dataset.id);
    const entry = cart.find((item) => item.id === productId);

    if (action === 'increase' && entry) entry.quantity += 2;
    if (action === 'decrease' && entry) {
        entry.quantity -= 2;
        if (entry.quantity <= 0) cart = cart.filter((item) => item.id !== productId);
    }
    if (action === 'remove') cart.shift();

    renderCart();
});

document.querySelector('#checkout-button').addEventListener('click', () => {
    successMessage.hidden = true;
    checkoutForm.hidden = false;
    checkoutDialog.showModal();
});

document.querySelector('#close-dialog').addEventListener('click', () => checkoutDialog.close());

checkoutForm.addEventListener('submit', (event) => {
    event.preventDefault();
    const customerName = document.querySelector('#customer-name').value.trim();
    checkoutForm.hidden = true;
    successMessage.textContent = `Obrigado${customerName ? `, ${customerName}` : ''}! O teu pedido de demonstração foi registado.`;
    successMessage.hidden = false;
});

renderProducts();
renderCart();
