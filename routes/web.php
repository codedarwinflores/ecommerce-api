<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Frontend de la tienda (Bootstrap 5)
|--------------------------------------------------------------------------
| Estas vistas son solo HTML/JS que consume la API en /api/*. La lógica de
| negocio, autenticación y validaciones viven exclusivamente en la API.
*/

Route::view('/', 'tienda.index')->name('tienda.index');
Route::view('/checkout', 'tienda.checkout')->name('tienda.checkout');
Route::view('/mis-compras', 'tienda.orders')->name('tienda.orders');
Route::view('/admin/productos', 'tienda.admin')->name('tienda.admin');

