<?php

use Illuminate\Support\Facades\Route;
use Jevo\JReviews\Http\Controllers\ModuleController;

Route::name('jReviews.manager.')->group(function (): void {
    Route::get('/', [ModuleController::class, 'index'])->name('index');
    Route::get('/{review}/edit', [ModuleController::class, 'edit'])->whereNumber('review')->name('edit');
    Route::post('/{review}', [ModuleController::class, 'update'])->whereNumber('review')->name('update');
    Route::post('/{review}/toggle', [ModuleController::class, 'toggle'])->whereNumber('review')->name('toggle');
    Route::post('/{review}/delete', [ModuleController::class, 'destroy'])->whereNumber('review')->name('destroy');
    Route::post('/bulk-action', [ModuleController::class, 'bulk'])->name('bulk');
});
