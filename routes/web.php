<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsClient;
use App\Http\Middleware\IsLivreur;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LivreurController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// ADMIN
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware(IsAdmin::class);
    Route::get('/admin/users', [AdminController::class, 'listUsers'])->name('admin.users');
    Route::get('/admin/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [App\Http\Controllers\AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Routes pour la gestion des commandes côté admin
    Route::middleware(['auth', IsAdmin::class])->group(function () {
        Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/admin/orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/admin/orders/{order}/assign-livreur', [OrderController::class, 'assignLivreur'])->name('admin.orders.assign-livreur');
        Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update-status');
    });
});

// CLIENT
Route::middleware(['auth'])->group(function () {
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard')->middleware(IsClient::class);
    Route::middleware(['auth', IsClient::class])->group(function () {
        Route::get('/client/orders/create', [App\Http\Controllers\ClientController::class, 'createOrder'])->name('client.orders.create');
        Route::post('/client/orders', [App\Http\Controllers\ClientController::class, 'storeOrder'])->name('client.orders.store');
    });
});

// LIVREUR
Route::middleware(['auth'])->group(function () {
    Route::get('/livreur/dashboard', [LivreurController::class, 'dashboard'])->name('livreur.dashboard')->middleware(IsLivreur::class);

    // Routes pour la gestion des commandes côté livreur
    Route::middleware(['auth', IsLivreur::class])->group(function () {
        Route::get('/livreur/orders/{order}', [LivreurController::class, 'showOrder'])->name('livreur.orders.show');
        Route::put('/livreur/orders/{order}/status', [LivreurController::class, 'updateOrderStatus'])->name('livreur.orders.update-status');
    });
});
