document.addEventListener('DOMContentLoaded', () => {
    refreshAuthUI();
    renderCart();

    document.addEventListener('cart:updated', renderCart);

    // ---------------- Login ----------------
    const formLogin = document.getElementById('form-login');
    formLogin?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const spinner = document.getElementById('login-spinner');
        spinner.classList.remove('d-none');

        const data = Object.fromEntries(new FormData(formLogin).entries());
        try {
            const res = await ApiClient.login(data);
            ApiClient.setSession(res.data.access_token, res.data.user);
            UI.toast('Bienvenido de nuevo, ' + res.data.user.name, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalLogin'))?.hide();
            formLogin.reset();
            refreshAuthUI();
            document.dispatchEvent(new CustomEvent('auth:login'));
        } catch (err) {
            UI.toast(UI.extractErrorMessage(err), 'danger');
        } finally {
            spinner.classList.add('d-none');
        }
    });

    // ---------------- Registro ----------------
    const formRegister = document.getElementById('form-register');
    formRegister?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const spinner = document.getElementById('register-spinner');
        spinner.classList.remove('d-none');

        const data = Object.fromEntries(new FormData(formRegister).entries());
        try {
            const res = await ApiClient.register(data);
            ApiClient.setSession(res.data.access_token, res.data.user);
            UI.toast('Cuenta creada exitosamente. ¡Bienvenido!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalRegister'))?.hide();
            formRegister.reset();
            refreshAuthUI();
            document.dispatchEvent(new CustomEvent('auth:login'));
        } catch (err) {
            UI.toast(UI.extractErrorMessage(err), 'danger');
        } finally {
            spinner.classList.add('d-none');
        }
    });

    // ---------------- Logout ----------------
    document.getElementById('btn-logout')?.addEventListener('click', async () => {
        try {
            await ApiClient.logout();
        } catch (_) {
            // Continuar de todos modos: limpiamos la sesión local.
        }
        ApiClient.clearSession();
        UI.toast('Sesión cerrada.', 'secondary');
        refreshAuthUI();
        window.location.href = '/';
    });
});

function refreshAuthUI() {
    const guestBox = document.getElementById('auth-guest');
    const userBox = document.getElementById('auth-user');
    const userName = document.getElementById('auth-user-name');

    if (ApiClient.isAuthenticated()) {
        const user = ApiClient.getUser();
        guestBox.classList.add('d-none');
        userBox.classList.remove('d-none');
        userBox.classList.add('d-flex');
        userName.textContent = user?.name || 'Cliente';
    } else {
        guestBox.classList.remove('d-none');
        userBox.classList.add('d-none');
        userBox.classList.remove('d-flex');
    }
}

function renderCart() {
    const items = Cart.getItems();
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total');
    const countEl = document.getElementById('cart-count');

    countEl.textContent = Cart.totalItems();
    totalEl.textContent = UI.formatCurrency(Cart.totalAmount());

    if (!container) return;

    if (items.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                Tu carrito está vacío.<br>Explora el catálogo y agrega productos.
            </div>`;
        return;
    }

    container.innerHTML = items.map((item) => `
        <div class="cart-item d-flex gap-2">
            <img src="${item.image_url || 'https://placehold.co/80x80?text=%20'}" width="56" height="56" class="rounded object-fit-cover flex-shrink-0" style="object-fit:cover;">
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between">
                    <span class="fw-semibold small">${item.name}</span>
                    <button class="btn btn-sm btn-link text-danger p-0" onclick="Cart.removeItem(${item.product_id})"><i class="bi bi-trash"></i></button>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <div class="input-group input-group-sm" style="width: 110px;">
                        <button class="btn btn-outline-secondary" onclick="Cart.updateQuantity(${item.product_id}, ${item.quantity - 1})">-</button>
                        <span class="input-group-text">${item.quantity}</span>
                        <button class="btn btn-outline-secondary" onclick="Cart.updateQuantity(${item.product_id}, ${Math.min(item.quantity + 1, item.stock)})">+</button>
                    </div>
                    <span class="fw-semibold">${UI.formatCurrency(item.price * item.quantity)}</span>
                </div>
            </div>
        </div>
    `).join('');
}
