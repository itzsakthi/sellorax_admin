<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - EasySell Admin Portal
|--------------------------------------------------------------------------
*/

Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/dashboard', [AdminController::class, 'dashboard']);

// Product Management
Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
Route::get('/add-product', [AdminController::class, 'createProduct'])->name('admin.add-product');
Route::post('/add-product', [AdminController::class, 'storeProduct'])->name('admin.store-product');
Route::get('/product-details', [AdminController::class, 'productDetails'])->name('admin.product-details');

// Scrap Requests View
Route::get('/requests', [AdminController::class, 'requestView'])->name('admin.request-view');

// 2nd Hand Products
Route::get('/second-hand', [AdminController::class, 'secondHand'])->name('admin.second-hand');
Route::post('/second-hand', [AdminController::class, 'storeSecondHand'])->name('admin.store-second-hand');

// Active & Inactive User Lists
Route::get('/active-list', [AdminController::class, 'activeList'])->name('admin.active-list');
Route::get('/inactive-list', [AdminController::class, 'inactiveList'])->name('admin.inactive-list');

// Service Requests
Route::get('/service-requests', [AdminController::class, 'serviceRequests'])->name('admin.service-requests');

// Logout
Route::match(['get', 'post'], '/logout', [AdminController::class, 'logout'])->name('admin.logout');
