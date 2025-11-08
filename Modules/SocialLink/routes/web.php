<?php

use Illuminate\Support\Facades\Route;
use Modules\SocialLink\app\Http\Controllers\SocialLinkController;


Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {
    Route::get('social-link', [SocialLinkController::class,'index'])->name('social-link.index');
    Route::post('social-link', [SocialLinkController::class,'store'])->name('social-link.store');
    Route::post('social-link/{id}', [SocialLinkController::class,'update'])->name('social-link.update');
    Route::delete('social-link/{id}', [SocialLinkController::class,'destroy'])->name('social-link.destroy');
    Route::put('/social-link/status-update/{id}', [SocialLinkController::class, 'statusUpdate'])->name('social-link.status-update');
});
