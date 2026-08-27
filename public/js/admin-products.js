document.addEventListener('DOMContentLoaded', () => {
    if (!ApiClient.isAuthenticated()) {
        document.getElementById('admin-guest').classList.remove('d-none');
        document.getElementById('admin-table').classList.add('d-none');
        document.getElementById('btn-new-product').classList.add('d-none');
        document.addEventListener('auth:login', () => window.location.reload());
        return;
    }

    loadProducts();

    document.getElementById('btn-new-product').addEventListener('click', () => {
        resetForm();
        document.getElementById('modalProductTitle').textContent = 'Nuevo producto';
    });

    document.getElementById('form-product').addEventListener('submit', handleSubmit);
});

let allProducts = [];

async function loadProducts(page = 1) {
    const tbody = document.getElementById('admin-tbody');
    tbody.innerHTML = `<tr><td colspan="6"><div class="skeleton" style="height:40px;"></div></td></tr>`.repeat(5);

    try {
        const res = await ApiClient.listProducts({ page, per_page: 20 });
        allProducts = res.data;
        renderTable(res.data);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">${UI.extractErrorMessage(err)}</td></tr>`;
    }
}

function renderTable(products) {
    const tbody = document.getElementById('admin-tbody');

    if (products.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">No hay productos registrados.</td></tr>`;
        return;
    }

    tbody.innerHTML = products.map((p) => `
        <tr>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <img src="${p.image_url || 'https://placehold.co/48x48'}" width="40" height="40" class="rounded" style="object-fit:cover;">
                    <span class="fw-semibold">${p.name}</span>
                </div>
            </td>
            <td class="text-muted small">${p.sku}</td>
            <td class="text-end">${UI.formatCurrency(p.price)}</td>
            <td class="text-center">${p.stock}</td>
            <td class="text-center">
                ${p.is_active ? '<span class="badge badge-stock-ok">Activo</span>' : '<span class="badge badge-stock-out">Inactivo</span>'}
            </td>
            <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary me-1" onclick="editProduct(${p.id})"><i class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${p.id})"><i class="bi bi-trash"></i></button>
            </td>
        </tr>
    `).join('');
}

function resetForm() {
    const form = document.getElementById('form-product');
    form.reset();
    form.querySelector('[name="id"]').value = '';
    form.querySelector('[name="is_active"]').checked = true;
}

function editProduct(id) {
    const product = allProducts.find((p) => p.id === id);
    if (!product) return;

    const form = document.getElementById('form-product');
    form.querySelector('[name="id"]').value = product.id;
    form.querySelector('[name="name"]').value = product.name;
    form.querySelector('[name="description"]').value = product.description || '';
    form.querySelector('[name="price"]').value = product.price;
    form.querySelector('[name="stock"]').value = product.stock;
    form.querySelector('[name="sku"]').value = product.sku;
    form.querySelector('[name="image_url"]').value = product.image_url || '';
    form.querySelector('[name="is_active"]').checked = product.is_active;

    document.getElementById('modalProductTitle').textContent = 'Editar producto';
    new bootstrap.Modal(document.getElementById('modalProduct')).show();
}

async function deleteProduct(id) {
    if (!confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')) return;

    try {
        await ApiClient.deleteProduct(id);
        UI.toast('Producto eliminado.', 'success');
        loadProducts();
    } catch (err) {
        UI.toast(UI.extractErrorMessage(err), 'danger');
    }
}

async function handleSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const spinner = document.getElementById('product-spinner');
    spinner.classList.remove('d-none');

    const formData = new FormData(form);
    const id = formData.get('id');

    const payload = {
        name: formData.get('name'),
        description: formData.get('description'),
        price: parseFloat(formData.get('price')),
        stock: parseInt(formData.get('stock'), 10),
        sku: formData.get('sku'),
        image_url: formData.get('image_url') || null,
        is_active: form.querySelector('[name="is_active"]').checked,
    };

    try {
        if (id) {
            await ApiClient.updateProduct(id, payload);
            UI.toast('Producto actualizado.', 'success');
        } else {
            await ApiClient.createProduct(payload);
            UI.toast('Producto creado.', 'success');
        }

        bootstrap.Modal.getInstance(document.getElementById('modalProduct'))?.hide();
        loadProducts();
    } catch (err) {
        UI.toast(UI.extractErrorMessage(err), 'danger');
    } finally {
        spinner.classList.add('d-none');
    }
}
