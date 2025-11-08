<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\app\Http\Controllers\ProductCategoryController;
use Modules\Product\app\Http\Controllers\ProductCategoryOptionController;
use Modules\Product\app\Http\Controllers\ProductController;
use Modules\Product\app\Http\Controllers\ProductSubCategoryController;
use Modules\Product\app\Http\Controllers\ProductUpdateController;
use Modules\Product\app\Http\Controllers\ReviewProductController;
use Modules\Product\app\Http\Controllers\UploadController;
use Modules\Product\app\Http\Controllers\Vendor\ProductController as VendorProductController;
use Modules\Product\app\Http\Controllers\Vendor\UploadController as VendorUploadController;

Route::middleware(['auth:admin', 'translation'])->name('admin.')->prefix('admin')->group(function () {
    Route::resource('categories', ProductCategoryController::class)->except(['show'])->names('categories');
    Route::put('categories/status-update/{id}', [ProductCategoryController::class, 'statusUpdate'])->name('categories.status-update');

    Route::resource('sub-categories', ProductSubCategoryController::class)->except(['show'])->names('sub-categories');
    Route::put('sub-categories/status-update/{id}', [ProductSubCategoryController::class, 'statusUpdate'])->name('sub-categories.status-update');

    Route::resource('category-options', ProductCategoryOptionController::class)->except(['show'])->names('category-options');
    Route::put('category-options/status-update/{id}', [ProductCategoryOptionController::class, 'statusUpdate'])->name('category-options.status-update');

    Route::resource('products', ProductController::class)->names('products')->except('index');
    Route::get('all-products', [ProductController::class, 'index'])->name('products.index');
    Route::get('admin-products', [ProductController::class, 'admin_products'])->name('owner.products');
    Route::get('seller-products', [ProductController::class, 'seller_products'])->name('seller.products');
    Route::post('products/status-update/{slug}', [ProductController::class, 'statusUpdate'])->name('product.status-update');
    Route::put('products/toggle-field/{slug}/{column}', [ProductController::class, 'toggleProductField'])->name('product.toggle-field');
    Route::get('products/{slug}/download', [ProductController::class, 'download'])->name('product.download');
    Route::post('products/documents/upload', [UploadController::class, 'upload'])->name('product.documents.upload');
    Route::delete('products/documents/delete/{id}', [UploadController::class, 'deleteUploadFile'])->name('product.documents.delete');

    Route::controller(ReviewProductController::class)->group(function () {
        Route::get('review/products', 'index')->name('review.products.index');
        Route::get('review/products/{slug}', 'show')->name('review.products.show');
        Route::post('review/products/status-update/{slug}', 'statusUpdate')->name('review.products.status-update');
    });
    Route::controller(ProductUpdateController::class)->group(function () {
        Route::get('update/products', 'index')->name('update.product.index');
        Route::get('update/products/{id}', 'show')->name('update.product.show');
        Route::delete('update/products/{id}', 'destroy')->name('update.product.destroy');
        Route::get('update/products/{id}/download', 'download')->name('update.product.download');
        Route::post('update/products/status-update/{id}', 'statusUpdate')->name('update.product.status-update');
    });

});

Route::middleware(['auth:web', 'multi.vendor','kyc.verify', 'translation'])->name('vendor.')->prefix('seller')->group(function () {
    Route::resource('products', VendorProductController::class)->names('products')->except('show');
    Route::post('products/documents/upload', [VendorUploadController::class, 'upload'])->name('product.documents.upload');
    Route::delete('products/documents/delete/{id}', [VendorUploadController::class, 'deleteUploadFile'])->name('product.documents.delete');
});
