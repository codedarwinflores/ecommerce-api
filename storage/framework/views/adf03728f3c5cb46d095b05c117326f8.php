<?php $__env->startSection('title', 'Catálogo'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero-tienda">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">Catálogo en vivo · API + Stripe</span>
                <h1 class="display-title fw-bold mt-2 mb-3" style="font-size: 2.5rem;">
                    Todo tu inventario, consumido en tiempo real desde la API.
                </h1>
                <p class="lead">
                    Este panel consume directamente los endpoints de <strong>GET /api/products</strong>,
                    crea órdenes con <strong>POST /api/orders</strong> y procesa pagos reales de prueba con Stripe.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="section-title h4 mb-0">Productos disponibles</h2>
        <form id="form-search" class="d-flex gap-2" role="search">
            <input type="search" class="form-control" name="search" placeholder="Buscar producto..." style="min-width: 240px;">
            <button class="btn btn-outline-accent" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div id="product-grid" class="row g-4">
        
        <?php for($i = 0; $i < 8; $i++): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="skeleton" style="height: 320px; border-radius: 14px;"></div>
            </div>
        <?php endfor; ?>
    </div>

    <nav class="mt-5">
        <ul class="pagination justify-content-center" id="pagination"></ul>
    </nav>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/catalog.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kodigo\ecommerce-api\resources\views/tienda/index.blade.php ENDPATH**/ ?>