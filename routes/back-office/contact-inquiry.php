<?php

use App\Http\Controllers\BackOffice\ContactInquiryController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['web', 'auth', 'permission.actions:contact_inquiry'],
], function () {
    Route::get('/', [ContactInquiryController::class, 'index'])->name('index');
    Route::put('/{contactInquiry}/status', [ContactInquiryController::class, 'update'])->name('update-status');
});
