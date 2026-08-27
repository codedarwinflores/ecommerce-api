document.addEventListener('DOMContentLoaded', async () => {
    const list = document.getElementById('orders-list');
    const guestBox = document.getElementById('orders-guest');

    if (!ApiClient.isAuthenticated()) {
        guestBox.classList.remove('d-none');
        return;
    }

    list.innerHTML = `<div class="skeleton" style="height: 100px;"></div>`.repeat(3);

    try {
        const res = await ApiClient.listOrders();
        renderOrders(res.data);
    } catch (err) {
        list.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>
                ${UI.extractErrorMessage(err)}
            </div>`;
    }
});

function renderOrders(orders) {
    const list = document.getElementById('orders-list');

    if (orders.length === 0) {
        list.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-bag fs-1 d-block mb-2"></i>
                Aún no tienes compras registradas. <a href="/">Explora el catálogo</a>.
            </div>`;
        return;
    }

    list.innerHTML = orders.map((order) => `
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <span class="fw-bold">${order.order_number}</span>
                        <span class="text-muted small ms-2">${new Date(order.created_at).toLocaleString('es-SV')}</span>
                    </div>
                    ${UI.statusBadge(order.status)}
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${order.items.map((item) => `
                                <tr>
                                    <td>${item.product_name}</td>
                                    <td class="text-center">${item.quantity}</td>
                                    <td class="text-end">${UI.formatCurrency(item.unit_price)}</td>
                                    <td class="text-end">${UI.formatCurrency(item.subtotal)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Total</td>
                                <td class="text-end">${UI.formatCurrency(order.total)}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    `).join('');
}
