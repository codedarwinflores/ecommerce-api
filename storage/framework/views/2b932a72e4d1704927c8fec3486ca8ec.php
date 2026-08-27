<?php $__env->startSection('title', 'Pagar'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="section-title mb-4">Finalizar compra</h2>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-body p-4">
                    <h3 class="h6 fw-bold mb-3">Resumen del pedido</h3>
                    <div id="checkout-items"></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total a pagar</span>
                        <span id="checkout-total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-body p-4">
                    <h3 class="h6 fw-bold mb-3"><i class="bi bi-credit-card"></i> Datos de pago (Stripe)</h3>

                    <div id="checkout-step-empty" class="empty-state d-none">
                        <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                        Tu carrito está vacío. <a href="<?php echo e(url('/')); ?>">Ir al catálogo</a>.
                    </div>

                    <div id="checkout-step-login" class="d-none">
                        <p class="text-muted small">Debe iniciar sesión para completar la compra.</p>
                        <button class="btn btn-accent w-100" data-bs-toggle="modal" data-bs-target="#modalLogin">Iniciar sesión</button>
                    </div>

                    <form id="form-checkout" class="d-none">
                        <div class="mb-3">
                            <label class="form-label small">Número de tarjeta, vencimiento y CVC</label>
                            <div id="card-element-container">
                                <div id="card-element"></div>
                            </div>
                            <div id="card-errors" class="text-danger small mt-2"></div>
                        </div>

                        <div class="alert alert-secondary small">
                            Tarjeta de prueba: <code>4242 4242 4242 4242</code> · cualquier fecha futura · CVC <code>123</code>.
                        </div>

                        <button type="submit" class="btn btn-accent w-100" id="btn-pay">
                            <span class="spinner-border spinner-border-sm d-none" id="pay-spinner"></span>
                            Pagar ahora
                        </button>
                    </form>

                    <div id="checkout-step-success" class="d-none text-center py-3">
                        <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                        <h3 class="h5 fw-bold">¡Pago exitoso!</h3>
                        <p class="text-muted small">Tu orden <strong id="success-order-number"></strong> fue procesada correctamente.</p>
                        <a href="<?php echo e(url('/mis-compras')); ?>" class="btn btn-accent">Ver mis compras</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://js.stripe.com/v3/"></script>
<script>
    const STRIPE_PUBLIC_KEY = <?php echo json_encode(config('services.stripe.key'), 15, 512) ?>;
</script>
<script src="<?php echo e(asset('js/checkout.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kodigo\ecommerce-api\resources\views/tienda/checkout.blade.php ENDPATH**/ ?>