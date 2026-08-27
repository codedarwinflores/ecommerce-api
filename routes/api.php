<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - E-commerce API
|--------------------------------------------------------------------------
| Todas las rutas están prefijadas con /api automáticamente por Laravel.
*/

// ---------------------------------------------------------------------
// Autenticación
// ---------------------------------------------------------------------
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('jwt.auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

// ---------------------------------------------------------------------
// Productos: listado y detalle públicos, escritura protegida
// ---------------------------------------------------------------------
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);

Route::middleware('jwt.auth')->group(function () {
    Route::post('products', [ProductController::class, 'store']);
    Route::put('products/{product}', [ProductController::class, 'update']);
    Route::patch('products/{product}', [ProductController::class, 'update']);
    Route::delete('products/{product}', [ProductController::class, 'destroy']);

    // -------------------------------------------------------------
    // Órdenes de compra e historial (requiere autenticación)
    // -------------------------------------------------------------
    Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{order}', [OrderController::class, 'show']);

    // -------------------------------------------------------------
    // Pagos con Stripe (requiere autenticación)
    // -------------------------------------------------------------
    Route::post('orders/{order}/pay/intent', [PaymentController::class, 'createIntent']);
    Route::post('orders/{order}/pay/confirm', [PaymentController::class, 'confirm']);
});
