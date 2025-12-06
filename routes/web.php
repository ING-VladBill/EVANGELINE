<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\CategoryController as ClientCategoryController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Ruta principal - Home del cliente
Route::get('/', [HomeController::class, 'index'])->name('client.home');

// Rutas del cliente (público)
Route::prefix('categoria')->name('client.')->group(function () {
    Route::get('/{slug}', [ClientCategoryController::class, 'show'])->name('category');
});

Route::prefix('producto')->name('client.')->group(function () {
    Route::get('/{id}', [ClientProductController::class, 'show'])->name('product');
});

// Carrito (disponible para invitados y usuarios)
Route::prefix('carrito')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/agregar', [CartController::class, 'add'])->name('add');
    Route::patch('/actualizar/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/eliminar/{id}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/vaciar', [CartController::class, 'clear'])->name('clear');
});

// Chatbot (disponible para todos)
Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('chatbot.chat');

// Rutas que requieren autenticación
Route::middleware('auth')->group(function () {
    // Checkout (solo usuarios autenticados)
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/procesar', [CheckoutController::class, 'process'])->name('process');
    });

    // Pedidos del cliente
    Route::prefix('mis-pedidos')->name('client.orders.')->group(function () {
        Route::get('/', [CheckoutController::class, 'orders'])->name('index');
        Route::get('/{id}', [CheckoutController::class, 'orderDetail'])->name('detail');
    });

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas del administrador (requieren autenticación y rol admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD de Productos
    Route::resource('products', AdminProductController::class);

    // CRUD de Categorías
    Route::resource('categories', AdminCategoryController::class);

    // CRUD de Usuarios
    Route::resource('users', AdminUserController::class);

    // Gestión de Pedidos
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
    
    // Actualizar estado de pedido (RUTA CORREGIDA)
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');
});

require __DIR__.'/auth.php';
