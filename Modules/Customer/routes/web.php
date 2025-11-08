<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\app\Http\Controllers\CustomerController;


Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {
    Route::controller(CustomerController::class)->group(function () {

        Route::get('all-users', 'index')->name('all-customers');
        Route::get('seller', 'author_users')->name('all-authors');
        Route::get('admin-seller-profile', 'admin_author_profile')->name('all-admin-author');
        Route::get('active-users', 'active_customer')->name('active-customers');
        Route::get('non-verified-users', 'non_verified_customers')->name('non-verified-customers');
        Route::get('banned-users', 'banned_customers')->name('banned-customers');
        Route::get('user-show/{id}', 'show')->name('customer-show');
        Route::put('customer-info-update/{id}', 'update')->name('customer-info-update');
        Route::put('customer-password-change/{id}', 'password_change')->name('customer-password-change');
        Route::post('send-banned-request/{id}', 'send_banned_request')->name('send-banned-request');
        Route::post('send-verify-request/{id}', 'send_verify_request')->name('send-verify-request');
        Route::post('send-verify-request-to-all', 'send_verify_request_to_all')->name('send-verify-request-to-all');
        Route::post('send-mail-to-user/{id}', 'send_mail_to_customer')->name('send-mail-to-customer');
        Route::get('send-bulk-mail', 'send_bulk_mail')->name('send-bulk-mail');
        Route::post('send-bulk-mail-to-all', 'send_bulk_mail_to_all')->name('send-bulk-mail-to-all');
        Route::delete('customer-delete/{id}', 'destroy')->name('customer-delete');

    });

});
