/**
 * Carrito de compras — persistido en localStorage, independiente por navegador.
 */
const Cart = (() => {
    const CART_KEY = 'tienda_cart';

    function getItems() {
        const raw = localStorage.getItem(CART_KEY);
        return raw ? JSON.parse(raw) : [];
    }

    function saveItems(items) {
        localStorage.setItem(CART_KEY, JSON.stringify(items));
        document.dispatchEvent(new CustomEvent('cart:updated', { detail: { items } }));
    }

    function addItem(product, quantity = 1) {
        const items = getItems();
        const existing = items.find((i) => i.product_id === product.id);

        if (existing) {
            existing.quantity = Math.min(existing.quantity + quantity, product.stock);
        } else {
            items.push({
                product_id: product.id,
                name: product.name,
                price: product.price,
                image_url: product.image_url,
                stock: product.stock,
                quantity: Math.min(quantity, product.stock),
            });
        }

        saveItems(items);
    }

    function updateQuantity(productId, quantity) {
        let items = getItems();
        if (quantity <= 0) {
            items = items.filter((i) => i.product_id !== productId);
        } else {
            items = items.map((i) => i.product_id === productId ? { ...i, quantity } : i);
        }
        saveItems(items);
    }

    function removeItem(productId) {
        saveItems(getItems().filter((i) => i.product_id !== productId));
    }

    function clear() {
        saveItems([]);
    }

    function totalItems() {
        return getItems().reduce((sum, i) => sum + i.quantity, 0);
    }

    function totalAmount() {
        return getItems().reduce((sum, i) => sum + (i.price * i.quantity), 0);
    }

    function toOrderPayload() {
        return getItems().map((i) => ({ product_id: i.product_id, quantity: i.quantity }));
    }

    return { getItems, addItem, updateQuantity, removeItem, clear, totalItems, totalAmount, toOrderPayload };
})();
