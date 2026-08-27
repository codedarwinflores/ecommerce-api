const CatalogPage = (() => {
    let currentPage = 1;
    let currentSearch = '';

    async function load(page = 1) {
        currentPage = page;
        const grid = document.getElementById('product-grid');

        try {
            const res = await ApiClient.listProducts({
                page: currentPage,
                search: currentSearch,
                per_page: 12,
            });

            renderGrid(res.data);
            renderPagination(res.meta);
        } catch (err) {
            grid.innerHTML = `
                <div class="col-12 empty-state">
                    <i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>
                    No se pudo cargar el catálogo. ${UI.extractErrorMessage(err)}
                </div>`;
        }
    }

    function renderGrid(products) {
        const grid = document.getElementById('product-grid');

        if (products.length === 0) {
            grid.innerHTML = `
                <div class="col-12 empty-state">
                    <i class="bi bi-search fs-1 d-block mb-2"></i>
                    No se encontraron productos con ese criterio.
                </div>`;
            return;
        }

        grid.innerHTML = products.map((p) => `
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-producto">
                    <img src="${p.image_url || 'https://placehold.co/400x300?text=Producto'}" class="card-img-top" alt="${p.name}">
                    <div class="card-body d-flex flex-column">
                        <h3 class="card-title mb-1">${p.name}</h3>
                        <p class="text-muted small mb-2" style="min-height: 2.4em;">${(p.description || '').substring(0, 70)}</p>
                        <div class="mb-2">${UI.stockBadge(p.stock)}</div>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="precio">${UI.formatCurrency(p.price)}</span>
                            <button class="btn btn-accent btn-sm" ${p.stock <= 0 ? 'disabled' : ''} onclick='CatalogPage.addToCart(${JSON.stringify(p)})'>
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function renderPagination(meta) {
        const pagination = document.getElementById('pagination');
        if (!meta || meta.last_page <= 1) {
            pagination.innerHTML = '';
            return;
        }

        let html = '';
        for (let i = 1; i <= meta.last_page; i++) {
            html += `
                <li class="page-item ${i === meta.current_page ? 'active' : ''}">
                    <button class="page-link" onclick="CatalogPage.load(${i})">${i}</button>
                </li>`;
        }
        pagination.innerHTML = html;
    }

    function addToCart(product) {
        Cart.addItem(product, 1);
        UI.toast(`"${product.name}" agregado al carrito.`, 'success');
    }

    document.addEventListener('DOMContentLoaded', () => {
        load(1);

        document.getElementById('form-search').addEventListener('submit', (e) => {
            e.preventDefault();
            currentSearch = new FormData(e.target).get('search') || '';
            load(1);
        });
    });

    return { load, addToCart };
})();
