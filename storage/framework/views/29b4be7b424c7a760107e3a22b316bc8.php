<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Tienda API'); ?> | E-commerce API</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-tienda navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(url('/')); ?>">Tienda<span class="brand-dot">API</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(url('/')); ?>">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->is('mis-compras') ? 'active' : ''); ?>" href="<?php echo e(url('/mis-compras')); ?>">Mis compras</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->is('admin/productos') ? 'active' : ''); ?>" href="<?php echo e(url('/admin/productos')); ?>">Administrar productos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/api/documentation')); ?>" target="_blank">Documentación <i class="bi bi-box-arrow-up-right small"></i></a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <div id="auth-guest" class="d-flex gap-2">
                    <button class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalLogin">Iniciar sesión</button>
                    <button class="btn btn-accent btn-sm" data-bs-toggle="modal" data-bs-target="#modalRegister">Crear cuenta</button>
                </div>
                <div id="auth-user" class="d-none align-items-center gap-2">
                    <span class="text-white-50 small">Hola, <span id="auth-user-name" class="text-white fw-semibold"></span></span>
                    <button class="btn btn-outline-light btn-sm" id="btn-logout">Salir</button>
                </div>
                <button class="btn btn-accent btn-sm position-relative ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart">
                    <i class="bi bi-cart3"></i> Carrito
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-fab-badge">0</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<?php echo $__env->yieldContent('content'); ?>

<footer class="border-top py-4 mt-5 bg-white">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <span class="text-muted small">&copy; <?php echo e(date('Y')); ?> Tienda API — Proyecto de demostración Laravel 12 + Stripe + Swagger.</span>
        <a href="<?php echo e(url('/api/documentation')); ?>" target="_blank" class="small">Ver documentación Swagger</a>
    </div>
</footer>


<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title section-title">Tu carrito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div id="cart-items" class="flex-grow-1 overflow-auto"></div>
        <div class="border-top pt-3 mt-2">
            <div class="d-flex justify-content-between mb-3">
                <span class="fw-semibold">Total</span>
                <span class="fw-bold fs-5" id="cart-total">$0.00</span>
            </div>
            <a href="<?php echo e(url('/checkout')); ?>" class="btn btn-accent w-100" id="btn-checkout">Proceder al pago</a>
        </div>
    </div>
</div>


<div class="modal fade" id="modalLogin" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title section-title">Iniciar sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-login">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="alert alert-secondary small mb-0">
                        Cuenta de prueba: <code>cliente@demo.com</code> / <code>password123</code>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-accent w-100">
                        <span class="spinner-border spinner-border-sm d-none" id="login-spinner"></span>
                        Ingresar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalRegister" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title section-title">Crear cuenta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-register">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="password" minlength="8" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Confirmar</label>
                            <input type="password" class="form-control" name="password_confirmation" minlength="8" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono <span class="text-muted">(opcional)</span></label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-accent w-100">
                        <span class="spinner-border spinner-border-sm d-none" id="register-spinner"></span>
                        Registrarme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" style="z-index: 1080;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/api-client.js')); ?>"></script>
<script src="<?php echo e(asset('js/cart.js')); ?>"></script>
<script src="<?php echo e(asset('js/ui-utils.js')); ?>"></script>
<script src="<?php echo e(asset('js/layout.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kodigo\ecommerce-api\resources\views/layouts/app.blade.php ENDPATH**/ ?>