<?php

use Illuminate\Support\Facades\Route;
use Modules\SiteAppearance\app\Http\Controllers\SectionSettingController;
use Modules\SiteAppearance\app\Http\Controllers\SiteAppearanceController;

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {
    Route::get('site-appearance', [SiteAppearanceController::class,'index'])->name('site-appearance.index');
    Route::put('site-appearance', [SiteAppearanceController::class,'update'])->name('site-appearance.update');
    Route::put('show-all-homepage', [SiteAppearanceController::class,'showAllHomePage'])->name('show.all.homepage');

    Route::get('section-settings', [SectionSettingController::class,'index'])->name('section-setting.index');
    Route::put('section-settings', [SectionSettingController::class,'update'])->name('section-setting.update');

});
