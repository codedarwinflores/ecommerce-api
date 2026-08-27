<?php $__env->startSection('title', 'Mis compras'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="section-title mb-4">Mis compras</h2>

    <div id="orders-guest" class="empty-state d-none">
        <i class="bi bi-lock fs-1 d-block mb-2"></i>
        Debe iniciar sesión para ver su historial de compras.
        <div class="mt-3">
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalLogin">Iniciar sesión</button>
        </div>
    </div>

    <div id="orders-list" class="d-flex flex-column gap-3"></div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/orders.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kodigo\ecommerce-api\resources\views/tienda/orders.blade.php ENDPATH**/ ?>