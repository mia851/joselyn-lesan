<?php

use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\ClienteController as AdminClienteController;
use App\Http\Controllers\Admin\CuponController as AdminCuponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\ReclamoController as AdminReclamoController;
use App\Http\Controllers\Admin\ReporteController as AdminReporteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReclamoController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tienda pública (storefront)
|--------------------------------------------------------------------------
*/
Route::get('/', [TiendaController::class, 'home'])->name('home');
Route::get('/productos', [TiendaController::class, 'catalogo'])->name('catalogo');
Route::get('/producto/{producto}', [TiendaController::class, 'show'])->name('producto.show');

// Membresías VIP y preventas
Route::get('/membresias-vip', [MembresiaController::class, 'index'])->name('membresias.index');
Route::get('/preventas-vip', [TiendaController::class, 'preventas'])->name('preventas');

// Carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito', [CarritoController::class, 'store'])->name('carrito.store');
Route::patch('/carrito/{key}', [CarritoController::class, 'update'])->name('carrito.update');
Route::delete('/carrito/{key}', [CarritoController::class, 'destroy'])->name('carrito.destroy');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/cupon', [CheckoutController::class, 'aplicarCupon'])->name('checkout.cupon');
Route::delete('/checkout/cupon', [CheckoutController::class, 'quitarCupon'])->name('checkout.cupon.quitar');
Route::get('/pedido/{pedido}/gracias', [CheckoutController::class, 'gracias'])->name('checkout.gracias');

/*
|--------------------------------------------------------------------------
| Cliente autenticado
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/mi-cuenta/perfil', [CuentaController::class, 'perfil'])->name('cuenta.perfil');
    Route::patch('/mi-cuenta/perfil', [CuentaController::class, 'actualizarPerfil'])->name('cuenta.perfil.update');
    Route::put('/mi-cuenta/perfil/password', [CuentaController::class, 'actualizarPassword'])->name('cuenta.perfil.password');
    Route::get('/mi-cuenta/pedidos', [CuentaController::class, 'pedidos'])->name('cuenta.pedidos');
    Route::patch('/mi-cuenta/pedidos/{pedido}/cancelar', [CuentaController::class, 'cancelarPedido'])->name('cuenta.pedidos.cancelar');
    Route::post('/mi-cuenta/pedidos/{pedido}/comprobante', [CuentaController::class, 'subirComprobante'])->name('cuenta.pedidos.comprobante');
    Route::get('/mi-cuenta/reclamos', [CuentaController::class, 'reclamos'])->name('cuenta.reclamos');
    Route::post('/reclamos', [ReclamoController::class, 'store'])->name('reclamos.store');
    Route::post('/membresias-vip/comprar', [MembresiaController::class, 'comprar'])->name('membresias.comprar');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze redirige aquí tras el login: enviamos a cada quien a su lugar.
Route::get('/dashboard', function () {
    return auth()->user()?->es_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Panel de administración
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Inventario
    Route::middleware('rol:inventario')->group(function () {
        Route::resource('productos', AdminProductoController::class)->except('show');
        Route::resource('categorias', AdminCategoriaController::class)->except('show');
    });

    // Ventas
    Route::middleware('rol:ventas')->group(function () {
        Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
        Route::get('pedidos/{pedido}', [AdminPedidoController::class, 'show'])->name('pedidos.show');
        Route::patch('pedidos/{pedido}/estado', [AdminPedidoController::class, 'updateEstado'])->name('pedidos.estado');
        Route::patch('pedidos/{pedido}/confirmar-pago', [AdminPedidoController::class, 'confirmarPago'])->name('pedidos.confirmar-pago');

        Route::get('clientes', [AdminClienteController::class, 'index'])->name('clientes.index');
        Route::patch('clientes/{cliente}/vip', [AdminClienteController::class, 'updateVip'])->name('clientes.vip');
        Route::post('clientes/{cliente}/cupon', [AdminClienteController::class, 'darCupon'])->name('clientes.cupon');

        Route::resource('cupones', AdminCuponController::class)->except('show')->parameters(['cupones' => 'cupon']);

        Route::get('reportes', [AdminReporteController::class, 'index'])->name('reportes.index');
        Route::get('reportes/exportar', [AdminReporteController::class, 'exportar'])->name('reportes.exportar');
    });

    // Atención al cliente
    Route::middleware('rol:atencion')->group(function () {
        Route::get('reclamos', [AdminReclamoController::class, 'index'])->name('reclamos.index');
        Route::get('reclamos/{reclamo}', [AdminReclamoController::class, 'show'])->name('reclamos.show');
        Route::patch('reclamos/{reclamo}', [AdminReclamoController::class, 'update'])->name('reclamos.update');
    });
});

require __DIR__.'/auth.php';
