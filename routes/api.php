<?php

use App\Http\Controllers\Api\V1\BlogController;
use App\Http\Controllers\Api\V1\BusinessSettingController;
use App\Http\Controllers\Api\V1\ContactInquiryController;
use App\Http\Controllers\Api\V1\FaqController;
use App\Http\Controllers\Api\V1\GalleryController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SliderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/website')
    ->name('api.v1.')
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::post('contact-us', [ContactInquiryController::class, 'store'])->name('contact-us.store');

        foreach ([
            'sliders' => SliderController::class,
            'services' => ServiceController::class,
            'blogs' => BlogController::class,
            'faqs' => FaqController::class,
            'galleries' => GalleryController::class,
            'packages' => PackageController::class,
            'reviews' => ReviewController::class,
            'business-settings' => BusinessSettingController::class,
        ] as $uri => $controller) {
            Route::get($uri, [$controller, 'index'])->name($uri.'.index');
            Route::get($uri.'/{ulid}', [$controller, 'show'])->name($uri.'.show');
        }
    });
