<?php

use Illuminate\Support\Facades\Route;
use Jevo\JReviews\Http\Controllers\FrontendReviewController;

Route::middleware(['web'])->prefix('jreviews')->name('jReviews.')->group(function (): void {
    Route::get('/{rid}/token', [FrontendReviewController::class, 'token'])
        ->whereNumber('rid')
        ->name('token');

    Route::get('/{rid}', [FrontendReviewController::class, 'index'])
        ->whereNumber('rid')
        ->name('list');

    Route::post('/{rid}', [FrontendReviewController::class, 'store'])
        ->whereNumber('rid')
        ->name('submit');
});
