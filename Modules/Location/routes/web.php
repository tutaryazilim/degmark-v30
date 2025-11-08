<?php

use Illuminate\Support\Facades\Route;
use Modules\Location\app\Http\Controllers\CityController;
use Modules\Location\app\Http\Controllers\StateController;
use Modules\Location\app\Http\Controllers\CountryController;

Route::middleware(['auth:admin', 'translation'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('country', [CountryController::class,'index'])->name('country.index');
    Route::post('country', [CountryController::class,'store'])->name('country.store');
    Route::post('country/{id}', [CountryController::class,'update'])->name('country.update');
    Route::delete('country/{id}', [CountryController::class,'destroy'])->name('country.destroy');
    Route::put('/country/status-update/{id}', [CountryController::class, 'statusUpdate'])->name('country.status-update');

    Route::get('state', [StateController::class,'index'])->name('state.index');
    Route::post('state', [StateController::class,'store'])->name('state.store');
    Route::post('state/{id}', [StateController::class,'update'])->name('state.update');
    Route::delete('state/{id}', [StateController::class,'destroy'])->name('state.destroy');
    Route::put('/state/status-update/{id}', [StateController::class, 'statusUpdate'])->name('state.status-update');

    Route::get('city', [CityController::class,'index'])->name('city.index');
    Route::post('city', [CityController::class,'store'])->name('city.store');
    Route::post('city/{id}', [CityController::class,'update'])->name('city.update');
    Route::delete('city/{id}', [CityController::class,'destroy'])->name('city.destroy');
    Route::put('/city/status-update/{id}', [CityController::class, 'statusUpdate'])->name('city.status-update');
});

Route::group(['middleware' => ['maintenance.mode', 'translation']], function () {
    Route::get('state-by-country/{country_id}', [StateController::class,'state_by_country'])->name('state.by.country');
    Route::get('city-by-state/{state_id}', [CityController::class,'city_by_state'])->name('city.by.state');
});
