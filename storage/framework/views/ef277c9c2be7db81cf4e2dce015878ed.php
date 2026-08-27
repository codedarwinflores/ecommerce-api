<?php $__env->startSection('title', 'Administrar productos'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="section-title mb-0">Administrar productos</h2>
        <button class="btn btn-accent" id="btn-new-product" data-bs-toggle="modal" data-bs-target="#modalProduct">
            <i class="bi bi-plus-lg"></i> Nuevo producto
        </button>
    </div>

    <div id="admin-guest" class="empty-state d-none">
        <i class="bi bi-lock fs-1 d-block mb-2"></i>
        Debe iniciar sesión para administrar el catálogo.
        <div class="mt-3">
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalLogin">Iniciar sesión</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle bg-white shadow-sm" style="border-radius: 14px;" id="admin-table">
            <thead>
                <tr class="text-muted small">
                    <th>Producto</th>
                    <th>SKU</th>
                    <th class="text-end">Precio</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody id="admin-tbody"></tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="modalProduct" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title section-title" id="modalProductTitle">Nuevo producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-product">
                <input type="hidden" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Precio (USD)</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="price" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" min="0" class="form-control" name="stock" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" class="form-control" name="sku" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL de imagen <span class="text-muted">(opcional)</span></label>
                        <input type="url" class="form-control" name="image_url">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="product-active" checked>
                        <label class="form-check-label" for="product-active">Producto activo (visible en catálogo)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-accent w-100">
                        <span class="spinner-border spinner-border-sm d-none" id="product-spinner"></span>
                        Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/admin-products.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kodigo\ecommerce-api\resources\views/tienda/admin.blade.php ENDPATH**/ ?>