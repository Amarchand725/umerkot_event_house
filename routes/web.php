<?php

use App\Http\Controllers\DeveloperController;
use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    abort(404);
});

Route::get('/', function () {
    return redirect()->route('back-office.auth.dashboard');
});

Route::controller(DeveloperController::class)->group(function () {
    Route::get('/user-credentials', 'userCredentials')->name('user-credentials');
    Route::get('/send-test-email', 'sendTestEmail')->name('send-test-email');
    Route::get('/invoice', 'invoice')->name('invoice');
});

Route::impersonate();

require __DIR__.'/auth.php';
