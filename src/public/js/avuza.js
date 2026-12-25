window.AvuzaCart = {
    storageKey: 'avuza-cart',
    items: [],
    init() {
        try { this.items = JSON.parse(localStorage.getItem(this.storageKey) || '[]'); }
        catch (_) { this.items = []; }
        if (!Array.isArray(this.items)) this.items = [];
        this.renderCount();
    },
    save() {
        localStorage.setItem(this.storageKey, JSON.stringify(this.items));
        this.renderCount();
    },
    addFromButton(button, quantity = 1) {
        this.add({
            slug: button.dataset.slug,
            name: button.dataset.name,
            price: Number(button.dataset.price || 0),
            unit: button.dataset.unit || 'sản phẩm',
            image: button.dataset.image || ''
        }, quantity);
    },
    add(product, quantity = 1) {
        if (!product?.slug) return;
        const existing = this.items.find(item => item.slug === product.slug);
        if (existing) existing.quantity += Number(quantity || 1);
        else this.items.push({ ...product, quantity: Number(quantity || 1) });
        this.save();
        const original = document.activeElement?.textContent;
        if (document.activeElement?.matches?.('.add-to-cart')) {
            document.activeElement.textContent = '✓ Đã thêm';
            setTimeout(() => { if (document.activeElement) document.activeElement.textContent = original || 'Thêm vào giỏ'; }, 900);
        }
    },
    setQuantity(slug, quantity) {
        const item = this.items.find(row => row.slug === slug);
        if (!item) return;
        item.quantity = Math.max(1, Number(quantity || 1));
        this.save();
    },
    remove(slug) {
        this.items = this.items.filter(item => item.slug !== slug);
        this.save();
    },
    clear() {
        this.items = [];
        this.save();
    },
    count() { return this.items.reduce((sum, item) => sum + Number(item.quantity || 0), 0); },
    total() { return this.items.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 0), 0); },
    format(value) { return new Intl.NumberFormat('cs-CZ').format(value) + ' Kč'; },
    renderCount() {
        const badge = document.getElementById('cart-count');
        if (badge) badge.textContent = this.count();
    }
};

async function initFavorites() {
    const buttons = document.querySelectorAll('.favorite-button');
    if (!buttons.length) return;

    try {
        const response = await fetch('/favorites/ids', {headers: {'Accept': 'application/json'}});
        if (!response.ok) return;
        const data = await response.json();
        const slugs = new Set(data.slugs || []);
        buttons.forEach(button => setFavoriteButton(button, slugs.has(button.dataset.slug)));
    } catch (_) {}

    buttons.forEach(button => {
        button.addEventListener('click', async () => {
            button.disabled = true;
            try {
                const response = await fetch(button.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });
                if (!response.ok) throw new Error('Không thể cập nhật yêu thích.');
                const data = await response.json();
                setFavoriteButton(button, data.active);
            } catch (error) {
                alert(error.message);
            } finally {
                button.disabled = false;
            }
        });
    });
}

function setFavoriteButton(button, active) {
    button.setAttribute('aria-pressed', active ? 'true' : 'false');
    button.textContent = active ? '♥' : '♡';
    button.classList.toggle('favorite-active', active);
}

document.addEventListener('DOMContentLoaded', () => {
    AvuzaCart.init();
    initFavorites();
});
