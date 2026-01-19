<?php

use App\Http\Controllers\Panel\Admin\ProductController;
use App\Http\Controllers\Panel\ClientController;
use App\Http\Controllers\Panel\ImportClientController;
use App\Http\Controllers\Panel\ImportProductController;
use App\Http\Controllers\Panel\OrderController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [UserController::class, 'login_view'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.send');

Route::middleware('auth')->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/', [UserController::class, 'statistic'])->name('statistic');
    Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('reset.password');

    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products/create', [ProductController::class, 'store'])->name('product.store');
    Route::get('/products/edit/{product}', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/products/edit/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/products/delete/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::get('/products/add/attribute/{product}', [ProductController::class, 'createAttribute'])->name('product.attribute.create');
    Route::post('/products/add/attribute/{product}', [ProductController::class, 'storeAttribute'])->name('product.attribute.store');
    Route::get('/products/import', [ImportProductController::class, 'form'])->name('product.import');
    Route::post('/products/import', [ImportProductController::class, 'import'])->name('product.import.form');

    Route::get('/users', [AdminUserController::class, 'index'])->name('user.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('user.create');
    Route::post('/users/create', [AdminUserController::class, 'store'])->name('user.store');
    Route::get('/users/edit/{user}', [AdminUserController::class, 'edit'])->name('user.edit');
    Route::put('/users/edit/{user}', [AdminUserController::class, 'update'])->name('user.update');

    Route::get('/clients', [ClientController::class, 'index'])->name('client.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('client.create');
    Route::post('/clients/create', [ClientController::class, 'store'])->name('client.store');
    Route::get('/clients/edit/{client}', [ClientController::class, 'edit'])->name('client.edit');
    Route::put('/clients/edit/{client}', [ClientController::class, 'update'])->name('client.update');
    Route::get('/clients/delete/{client}', [ClientController::class, 'destroy'])->name('client.destroy');
    Route::get('/clients/import', [ImportClientController::class, 'form'])->name('client.import');
    Route::post('/clients/import', [ImportClientController::class, 'import'])->name('client.import.form');

    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('order.create');
    Route::post('/orders/create', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders/edit/{order}', [OrderController::class, 'edit'])->name('order.edit');
    Route::put('/orders/edit/{order}', [OrderController::class, 'update'])->name('order.update');
    Route::get('/orders/delete/{order}', [OrderController::class, 'destroy'])->name('order.destroy');
});
