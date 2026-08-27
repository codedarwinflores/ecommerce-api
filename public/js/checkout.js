document.addEventListener('DOMContentLoaded', () => {
    renderSummary();

    const items = Cart.getItems();
    const stepEmpty = document.getElementById('checkout-step-empty');
    const stepLogin = document.getElementById('checkout-step-login');
    const formCheckout = document.getElementById('form-checkout');

    if (items.length === 0) {
        stepEmpty.classList.remove('d-none');
        return;
    }

    if (!ApiClient.isAuthenticated()) {
        stepLogin.classList.remove('d-none');
        document.addEventListener('auth:login', () => window.location.reload());
        return;
    }

    formCheckout.classList.remove('d-none');
    initStripeForm();
});

function renderSummary() {
    const items = Cart.getItems();
    const container = document.getElementById('checkout-items');

    container.innerHTML = items.map((item) => `
        <div class="d-flex justify-content-between small mb-2">
            <span>${item.quantity} × ${item.name}</span>
            <span class="fw-semibold">${UI.formatCurrency(item.price * item.quantity)}</span>
        </div>
    `).join('');

    document.getElementById('checkout-total').textContent = UI.formatCurrency(Cart.totalAmount());
}

function initStripeForm() {
    if (!STRIPE_PUBLIC_KEY) {
        document.getElementById('card-errors').textContent = 'Falta configurar STRIPE_KEY en el archivo .env del proyecto.';
        return;
    }

    const stripe = Stripe(STRIPE_PUBLIC_KEY);
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: { base: { fontSize: '15px', fontFamily: 'Inter, sans-serif' } },
    });
    cardElement.mount('#card-element');

    cardElement.on('change', (event) => {
        document.getElementById('card-errors').textContent = event.error ? event.error.message : '';
    });

    const form = document.getElementById('form-checkout');
    const btnPay = document.getElementById('btn-pay');
    const spinner = document.getElementById('pay-spinner');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        btnPay.disabled = true;
        spinner.classList.remove('d-none');

        try {
            // 1. Crear la orden a partir del carrito.
            const orderRes = await ApiClient.createOrder(Cart.toOrderPayload());
            const order = orderRes.data;

            // 2. Crear el PaymentIntent en Stripe para esa orden.
            const intentRes = await ApiClient.createPaymentIntent(order.id);
            const clientSecret = intentRes.data.client_secret;

            // 3. Crear el método de pago con Stripe.js a partir de los datos de la tarjeta.
            const { paymentMethod, error: pmError } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

            if (pmError) {
                document.getElementById('card-errors').textContent = pmError.message;
                btnPay.disabled = false;
                spinner.classList.add('d-none');
                return;
            }

            // 4. Confirmar el pago en nuestra API (que a su vez confirma el PaymentIntent en Stripe).
            const confirmRes = await ApiClient.confirmPayment(order.id, paymentMethod.id);

            if (confirmRes.data.order_status === 'paid') {
                Cart.clear();
                form.classList.add('d-none');
                document.getElementById('success-order-number').textContent = order.order_number;
                document.getElementById('checkout-step-success').classList.remove('d-none');
                UI.toast('¡Pago procesado exitosamente!', 'success');
            } else {
                UI.toast('El pago no se completó. Estado: ' + confirmRes.data.order_status, 'warning');
            }
        } catch (err) {
            UI.toast(UI.extractErrorMessage(err), 'danger');
        } finally {
            btnPay.disabled = false;
            spinner.classList.add('d-none');
        }
    });
}
