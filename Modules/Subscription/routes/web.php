<?php

use Illuminate\Support\Facades\Route;
use Modules\Subscription\app\Http\Controllers\Admin\SubscriptionPlanController;
use Modules\Subscription\app\Http\Controllers\PaymentController;

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {

    Route::resource('subscription-plan', SubscriptionPlanController::class)->names('subscription-plan')->except('show');

    Route::controller(SubscriptionPlanController::class)->group(function () {
        Route::get('subscription-history', 'subscription_history')->name('subscription-history');
        Route::get('assign-plan', 'assign_plan')->name('assign-plan');
        Route::post('assign-plan-store', 'assign_plan_store')->name('store-assign-plan');
    });
});

Route::group(['as' => 'subscription.', 'prefix' => 'subscription', 'middleware' => ['maintenance.mode', 'translation', 'auth:web']], function () {
    Route::controller(PaymentController::class)->group(function () {
        Route::get('payment/{id}', 'index')->name('payment');
        Route::get('free-plan/{id}', 'freePlan')->name('free-plan');
    });
});
