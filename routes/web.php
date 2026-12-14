<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminAuthMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sellorax Admin Portal
|--------------------------------------------------------------------------
*/

// Authentication
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Portal
Route::middleware([AdminAuthMiddleware::class])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // SELL PRODUCTS (5 Pages)
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::post('/categories/{id}/update', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');

    Route::get('/sub-categories', [AdminController::class, 'subCategories'])->name('admin.sub-categories');
    Route::post('/sub-categories', [AdminController::class, 'storeSubCategory'])->name('admin.sub-categories.store');
    Route::post('/sub-categories/{id}/update', [AdminController::class, 'updateSubCategory'])->name('admin.sub-categories.update');
    Route::delete('/sub-categories/{id}', [AdminController::class, 'destroySubCategory'])->name('admin.sub-categories.destroy');

    Route::get('/attributes', [AdminController::class, 'attributes'])->name('admin.attributes');
    Route::post('/attributes', [AdminController::class, 'storeAttribute'])->name('admin.attributes.store');
    Route::post('/attributes/{id}/update', [AdminController::class, 'updateAttribute'])->name('admin.attributes.update');
    Route::delete('/attributes/{id}', [AdminController::class, 'destroyAttribute'])->name('admin.attributes.destroy');

    Route::get('/brands', [AdminController::class, 'brands'])->name('admin.brands');
    Route::post('/brands', [AdminController::class, 'storeBrand'])->name('admin.brands.store');
    Route::post('/brands/{id}/update', [AdminController::class, 'updateBrand'])->name('admin.brands.update');
    Route::delete('/brands/{id}', [AdminController::class, 'destroyBrand'])->name('admin.brands.destroy');

    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::post('/products/{id}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');

    // BUY PRODUCTS
    Route::get('/second-hand', [AdminController::class, 'secondHand'])->name('admin.second-hand');
    Route::post('/second-hand', [AdminController::class, 'storeSecondHand'])->name('admin.store-second-hand');
    Route::post('/second-hand/{id}/update', [AdminController::class, 'updateSecondHand'])->name('admin.update-second-hand');
    Route::delete('/second-hand/{id}', [AdminController::class, 'destroySecondHand'])->name('admin.destroy-second-hand');

    // CLEARANCE STOCK (Under Buy Products)
    Route::get('/clearance-stock', [AdminController::class, 'clearanceStock'])->name('admin.clearance');
    Route::post('/clearance-stock', [AdminController::class, 'storeClearanceStock'])->name('admin.clearance.store');
    Route::post('/clearance-stock/{id}/update', [AdminController::class, 'updateClearanceStock'])->name('admin.clearance.update');
    Route::delete('/clearance-stock/{id}', [AdminController::class, 'destroyClearanceStock'])->name('admin.clearance.destroy');

    // OPERATIONS
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');

    Route::get('/requests', [AdminController::class, 'requestView'])->name('admin.request-view');
    Route::post('/requests/{id}/status', [AdminController::class, 'updateScrapStatus'])->name('admin.scrap.status');

    Route::get('/service-requests', [AdminController::class, 'serviceRequests'])->name('admin.service-requests');
    Route::post('/service-requests/{id}/status', [AdminController::class, 'updateServiceStatus'])->name('admin.service.status');
    Route::post('/service-requests/{id}/update', [AdminController::class, 'updateServiceRequest'])->name('admin.service.update');
    Route::delete('/service-requests/{id}', [AdminController::class, 'destroyServiceRequest'])->name('admin.service.destroy');

    // SERVICE CATALOG (Appliances & Issues)
    Route::get('/service-catalog', [AdminController::class, 'serviceCatalog'])->name('admin.service-catalog');
    Route::post('/service-catalog/appliances', [AdminController::class, 'storeServiceAppliance'])->name('admin.service-catalog.appliances.store');
    Route::post('/service-catalog/appliances/{id}/update', [AdminController::class, 'updateServiceAppliance'])->name('admin.service-catalog.appliances.update');
    Route::delete('/service-catalog/appliances/{id}', [AdminController::class, 'destroyServiceAppliance'])->name('admin.service-catalog.appliances.destroy');
    Route::post('/service-catalog/issues', [AdminController::class, 'storeServiceIssue'])->name('admin.service-catalog.issues.store');
    Route::post('/service-catalog/issues/{id}/update', [AdminController::class, 'updateServiceIssue'])->name('admin.service-catalog.issues.update');
    Route::delete('/service-catalog/issues/{id}', [AdminController::class, 'destroyServiceIssue'])->name('admin.service-catalog.issues.destroy');

    // CUSTOMERS
    Route::get('/active-list', [AdminController::class, 'activeList'])->name('admin.active-list');
    Route::get('/inactive-list', [AdminController::class, 'inactiveList'])->name('admin.inactive-list');
});
