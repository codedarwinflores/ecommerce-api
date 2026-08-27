/**
 * Utilidades de interfaz compartidas por todas las páginas de la tienda.
 */
const UI = (() => {
    function formatCurrency(amount) {
        return new Intl.NumberFormat('es-SV', { style: 'currency', currency: 'USD' }).format(amount);
    }

    function toast(message, variant = 'primary') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const id = `toast-${Date.now()}`;
        const el = document.createElement('div');
        el.id = id;
        el.className = `toast align-items-center text-bg-${variant} border-0`;
        el.setAttribute('role', 'alert');
        el.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>`;
        container.appendChild(el);

        const toast = new bootstrap.Toast(el, { delay: 4000 });
        toast.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    function extractErrorMessage(err) {
        if (!err) return 'Ocurrió un error inesperado.';
        if (err.errors) {
            const firstField = Object.keys(err.errors)[0];
            return err.errors[firstField][0];
        }
        return err.message || 'Ocurrió un error inesperado.';
    }

    function stockBadge(stock) {
        if (stock <= 0) return '<span class="badge badge-stock-out">Agotado</span>';
        if (stock <= 5) return `<span class="badge badge-stock-low">Últimas ${stock} unidades</span>`;
        return '<span class="badge badge-stock-ok">Disponible</span>';
    }

    function statusBadge(status) {
        const labels = {
            pending: 'Pendiente de pago',
            paid: 'Pagada',
            cancelled: 'Cancelada',
            failed: 'Pago fallido',
        };
        return `<span class="badge badge-status-${status}">${labels[status] || status}</span>`;
    }

    function requireAuthOrRedirect() {
        if (!ApiClient.isAuthenticated()) {
            toast('Debe iniciar sesión para continuar.', 'warning');
            const modalEl = document.getElementById('modalLogin');
            if (modalEl) new bootstrap.Modal(modalEl).show();
            return false;
        }
        return true;
    }

    return { formatCurrency, toast, extractErrorMessage, stockBadge, statusBadge, requireAuthOrRedirect };
})();
