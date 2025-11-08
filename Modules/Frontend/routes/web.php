<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\app\Http\Controllers\CounterSectionController;
use Modules\Frontend\app\Http\Controllers\GlobalSectionController;
use Modules\Frontend\app\Http\Controllers\HeroSectionController;
use Modules\Frontend\app\Http\Controllers\MobileAppSectionController;
use Modules\Frontend\app\Http\Controllers\SpecialOfferController;
use Modules\Frontend\app\Http\Controllers\SubscriptionBoxSectionController;
use Modules\Frontend\app\Http\Controllers\WhyChooseUsSectionController;

Route::group(['middleware' => 'auth:admin', 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('intro-section', [HeroSectionController::class, 'index'])->name('hero-section.index');
    Route::put('intro-section', [HeroSectionController::class, 'update'])->name('hero-section.update');
    Route::get('why-choose-us-section', [WhyChooseUsSectionController::class, 'index'])->name('why-choose-us-section.index');
    Route::put('why-choose-us-section', [WhyChooseUsSectionController::class, 'update'])->name('why-choose-us-section.update');
    Route::get('counter-section', [CounterSectionController::class, 'index'])->name('counter-section.index');
    Route::put('counter-section', [CounterSectionController::class, 'update'])->name('counter-section.update');
    Route::get('special-offer-section', [SpecialOfferController::class, 'index'])->name('special-offer-section.index');
    Route::put('special-offer-section', [SpecialOfferController::class, 'update'])->name('special-offer-section.update');
    Route::get('mobile-app-section', [MobileAppSectionController::class, 'index'])->name('mobile-app-section.index');
    Route::put('mobile-app-section', [MobileAppSectionController::class, 'update'])->name('mobile-app-section.update');
    Route::get('subscription-box-section', [SubscriptionBoxSectionController::class, 'index'])->name('subscription-box-section.index');
    Route::put('subscription-box-section', [SubscriptionBoxSectionController::class, 'update'])->name('subscription-box-section.update');

    Route::controller(GlobalSectionController::class)->group(function () {
        Route::get('contact-section', 'contactSection')->name('contact-section.index');
        Route::put('contact-section', 'contactSectionUpdate')->name('contact-section.update');
        Route::get('ads-section', 'adsSection')->name('ads-section.index');
        Route::put('ads-section', 'adsSectionUpdate')->name('ads-section.update');
        Route::get('footer-section', 'footerSection')->name('footer-section.index');
        Route::put('footer-section', 'footerSectionUpdate')->name('footer-section.update');
    });
});
