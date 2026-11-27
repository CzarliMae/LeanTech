/* ╭─[ LEANTECH : SOUND LAB PREVIEW ]──────────────────────╮ */
/* ╰───────────────────────────────────────────────────────╯ */

const previewKeys = document.querySelectorAll("[data-preview-key]");

/* └─ Find Preview Key */

const getPreviewKey = (code) => {
    return document.querySelector(`[data-preview-key="${code}"]`);
};

/* └─ Activate Key */

const activatePreviewKey = (key) => {
    if (!key) {
        return;
    }

    key.classList.add("is-active");
};

/* └─ Release Key */

const releasePreviewKey = (key) => {
    if (!key) {
        return;
    }

    key.classList.remove("is-active");
};

/* └─ Physical Keyboard Input */

document.addEventListener("keydown", (event) => {
    const key = getPreviewKey(event.code);

    activatePreviewKey(key);
});

document.addEventListener("keyup", (event) => {
    const key = getPreviewKey(event.code);

    releasePreviewKey(key);
});

/* └─ Mouse / Touch Input */

previewKeys.forEach((key) => {
    key.addEventListener("pointerdown", () => {
        activatePreviewKey(key);
    });

    key.addEventListener("pointerup", () => {
        releasePreviewKey(key);
    });

    key.addEventListener("pointerleave", () => {
        releasePreviewKey(key);
    });
});

/* Point-of-sale transaction preview */
const saleProduct = document.querySelector('#sale-product');
const saleQuantity = document.querySelector('#sale-quantity');

const updateSalePreview = () => {
    if (!saleProduct || !saleQuantity) return;
    const option = saleProduct.selectedOptions[0];
    const price = Number(option?.dataset.price || 0);
    const stock = option?.dataset.stock || '-';
    const quantity = Math.max(Number(saleQuantity.value || 0), 0);
    const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
    document.querySelector('#preview-price').textContent = formatter.format(price);
    document.querySelector('#preview-stock').textContent = stock;
    document.querySelector('#preview-total').textContent = formatter.format(price * quantity);
    if (option?.dataset.stock) saleQuantity.max = option.dataset.stock;
};

saleProduct?.addEventListener('change', updateSalePreview);
saleQuantity?.addEventListener('input', updateSalePreview);
updateSalePreview();

/* Public storefront */
const money = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
const toast = document.querySelector('[data-toast]');
let toastTimer;

const showToast = (message) => {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2200);
};

/* Catalog filtering */
document.querySelectorAll('[data-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-filter]').forEach((item) => item.classList.remove('is-active'));
        button.classList.add('is-active');
        document.querySelectorAll('[data-category]').forEach((card) => {
            card.hidden = button.dataset.filter !== 'all' && card.dataset.category !== button.dataset.filter;
        });
    });
});

/* Cart */
let cart = [];
try {
    cart = JSON.parse(localStorage.getItem('leantech-cart') || '[]');
} catch {
    cart = [];
}

const cartItems = document.querySelector('[data-cart-items]');
const cartCount = document.querySelector('.cart-count');
const cartTotal = document.querySelector('[data-cart-total]');

const saveCart = () => {
    localStorage.setItem('leantech-cart', JSON.stringify(cart));
};

const renderCart = () => {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    if (cartCount) cartCount.textContent = count;
    if (cartTotal) cartTotal.textContent = money.format(total);
    if (!cartItems) return;
    if (!cart.length) {
        cartItems.innerHTML = '<p class="cart-empty">Your cart is waiting for something good.</p>';
        return;
    }
    cartItems.innerHTML = cart.map((item) => `
        <article class="cart-item">
            <div><strong>${item.name}</strong><small>${money.format(item.price)} each</small>
                <div class="cart-item-controls"><button data-cart-action="decrease" data-cart-id="${item.id}">-</button><span>${item.quantity}</span><button data-cart-action="increase" data-cart-id="${item.id}">+</button><button data-cart-action="remove" data-cart-id="${item.id}">Remove</button></div>
            </div><strong>${money.format(item.price * item.quantity)}</strong>
        </article>`).join('');
};

const addToCart = (product) => {
    const existing = cart.find((item) => item.id === product.id);
    if (existing) existing.quantity += 1;
    else cart.push({ ...product, quantity: 1 });
    saveCart();
    renderCart();
    showToast(`${product.name} added to cart`);
};

document.querySelectorAll('[data-add-cart]').forEach((button) => {
    button.addEventListener('click', () => addToCart({ id: button.dataset.id, name: button.dataset.name, price: Number(button.dataset.price) }));
});

cartItems?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-cart-action]');
    if (!button) return;
    const item = cart.find((entry) => entry.id === button.dataset.cartId);
    if (!item) return;
    if (button.dataset.cartAction === 'increase') item.quantity += 1;
    if (button.dataset.cartAction === 'decrease') item.quantity -= 1;
    if (button.dataset.cartAction === 'remove' || item.quantity < 1) cart = cart.filter((entry) => entry.id !== item.id);
    saveCart();
    renderCart();
});

const setCartOpen = (open) => {
    document.body.classList.toggle('cart-open', open);
    document.querySelector('.cart-drawer')?.setAttribute('aria-hidden', String(!open));
};
document.querySelector('.cart-button')?.addEventListener('click', (event) => { event.preventDefault(); setCartOpen(true); });
document.querySelectorAll('[data-cart-close]').forEach((button) => button.addEventListener('click', () => setCartOpen(false)));
document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setCartOpen(false); });
document.querySelector('[data-copy-order]')?.addEventListener('click', async () => {
    if (!cart.length) return showToast('Your cart is empty');
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    const summary = ['LeanTech order request', '', ...cart.map((item) => `${item.quantity}x ${item.name} - ${money.format(item.price * item.quantity)}`), '', `Total: ${money.format(total)}`].join('\n');
    try {
        await navigator.clipboard.writeText(summary);
        showToast('Order summary copied');
    } catch {
        showToast('Copy is unavailable in this browser');
    }
});
renderCart();

/* Keyboard customizer */
const customState = { layout: { value: '65', price: 4899 }, switch: { value: 'Linear', price: 0 }, color: { value: 'Lavender', price: 0 } };
const customBoard = document.querySelector('[data-custom-board]');
const customKeys = document.querySelector('[data-custom-keys]');

const renderCustomizer = () => {
    if (!customBoard || !customKeys) return;
    customBoard.className = `custom-board layout-${customState.layout.value} color-${customState.color.value.toLowerCase()}`;
    const keyCount = customState.layout.value === 'tkl' ? 64 : customState.layout.value === '75' ? 56 : 52;
    customKeys.innerHTML = '<span></span>'.repeat(keyCount);
    document.querySelector('[data-layout-label]').textContent = customState.layout.value.toUpperCase();
    const name = `LT${customState.layout.value.toUpperCase()} / ${customState.switch.value} / ${customState.color.value}`;
    const price = customState.layout.price + customState.switch.price + customState.color.price;
    document.querySelector('[data-build-name]').textContent = name;
    document.querySelector('[data-build-price]').textContent = money.format(price);
};

document.querySelectorAll('[data-custom-option]').forEach((button) => {
    button.addEventListener('click', () => {
        const group = button.dataset.customOption;
        document.querySelectorAll(`[data-custom-option="${group}"]`).forEach((item) => item.classList.remove('is-active'));
        button.classList.add('is-active');
        customState[group] = { value: button.dataset.value, price: Number(button.dataset.price) };
        renderCustomizer();
    });
});

document.querySelector('[data-add-custom]')?.addEventListener('click', () => {
    const name = `LT${customState.layout.value.toUpperCase()} Custom / ${customState.switch.value} / ${customState.color.value}`;
    const price = customState.layout.price + customState.switch.price + customState.color.price;
    addToCart({ id: `custom-${customState.layout.value}-${customState.switch.value}-${customState.color.value}`.toLowerCase(), name, price });
});
renderCustomizer();

/* Synthesized switch sound lab */
let selectedSound = 'linear';
document.querySelectorAll('[data-sound-type]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-sound-type]').forEach((item) => item.classList.remove('is-active'));
        button.classList.add('is-active');
        selectedSound = button.dataset.soundType;
    });
});

const playSwitchSound = () => {
    const AudioContext = window.AudioContext || window.webkitAudioContext;
    if (!AudioContext) return;
    const context = new AudioContext();
    const now = context.currentTime;
    const oscillator = context.createOscillator();
    const gain = context.createGain();
    const settings = {
        linear: { frequency: 145, duration: .055, volume: .09, type: 'sine' },
        tactile: { frequency: 210, duration: .075, volume: .12, type: 'triangle' },
        clicky: { frequency: 720, duration: .035, volume: .1, type: 'square' },
    }[selectedSound];
    oscillator.type = settings.type;
    oscillator.frequency.setValueAtTime(settings.frequency, now);
    oscillator.frequency.exponentialRampToValueAtTime(Math.max(50, settings.frequency * .55), now + settings.duration);
    gain.gain.setValueAtTime(settings.volume, now);
    gain.gain.exponentialRampToValueAtTime(.001, now + settings.duration);
    oscillator.connect(gain).connect(context.destination);
    oscillator.start(now);
    oscillator.stop(now + settings.duration);
    oscillator.addEventListener('ended', () => context.close());
};

previewKeys.forEach((key) => key.addEventListener('pointerdown', playSwitchSound));
document.addEventListener('keydown', (event) => {
    if (!event.repeat && getPreviewKey(event.code)) playSwitchSound();
});
