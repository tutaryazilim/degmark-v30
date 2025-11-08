<?php

use Illuminate\Support\Facades\Route;
use Modules\PageBuilder\app\Http\Controllers\ErrorPageController;
use Modules\PageBuilder\app\Http\Controllers\AboutUsPageController;
use Modules\PageBuilder\app\Http\Controllers\BecomeAuthorPageController;
use Modules\PageBuilder\app\Http\Controllers\CustomizeablePageController;
use Modules\PageBuilder\app\Http\Controllers\ProductTypePageController;

Route::middleware(['auth:admin', 'translation'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('custom-pages')->name('custom-pages.')->controller(CustomizeablePageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{page}/edit', 'edit')->name('edit');
        Route::put('/{page}/update', 'update')->name('update');
        Route::delete('/{page}', 'destroy')->name('destroy');
        Route::put('/status-update/{page}', 'statusUpdate')->name('update-status');
    });

    Route::get('about-us', [AboutUsPageController::class, 'index'])->name('about-us.index');
    Route::put('about-us', [AboutUsPageController::class, 'update'])->name('about-us.update');

    Route::get('error-page', [ErrorPageController::class, 'index'])->name('error-page.index');
    Route::put('error-page', [ErrorPageController::class, 'update'])->name('error-page.update');

    Route::get('become-author', [BecomeAuthorPageController::class, 'index'])->name('become-author.index');
    Route::put('become-author', [BecomeAuthorPageController::class, 'update'])->name('become-author.update');
    
    Route::get('product-type-page', [ProductTypePageController::class, 'index'])->name('product-type-page.index');
    Route::put('product-type-page', [ProductTypePageController::class, 'update'])->name('product-type-page.update');
});
