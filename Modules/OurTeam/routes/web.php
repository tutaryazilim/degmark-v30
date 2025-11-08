<?php

use Illuminate\Support\Facades\Route;
use Modules\OurTeam\app\Http\Controllers\OurTeamController;

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {
    Route::resource('ourteam', OurTeamController::class)->names('ourteam')->except('show');
});
