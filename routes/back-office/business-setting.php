<?php

use App\Modules\BusinessSetting\Http\Controllers\BusinessSettingController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['web', 'auth', 'permission.actions:business_setting'],
], function () {
    Route::get('/', [BusinessSettingController::class, 'index'])->name('index');
    Route::put('/{businessSetting}', [BusinessSettingController::class, 'update'])->name('update');
});
