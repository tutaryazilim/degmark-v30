<?php

use Illuminate\Support\Facades\Route;
use Modules\Kyc\app\Http\Controllers\KycController;

Route::middleware(['auth:admin', 'translation'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('kyc-setting', [KycController::class, 'index'])->name('kyc.setting');
    Route::put('kyc-setting', [KycController::class, 'update'])->name('kyc.update');
    Route::get('kyc-verification-requests', [KycController::class, 'verification_requests'])->name('kyc.requests');
    Route::get('kyc-verification-requests/{id}', [KycController::class, 'show_verification_requests'])->name('kyc.show');
    Route::post('kyc-verification-requests/{id}', [KycController::class, 'statusUpdate'])->name('kyc.status-update');
    Route::delete('kyc-verification-requests/{id}', [KycController::class, 'destroy'])->name('kyc.destroy');
});