<?php

use App\Http\Controllers\Frontend\ZenithaLmsBlogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Blog Module Routes
|--------------------------------------------------------------------------
*/

// Web Routes
Route::middleware('feature:blog')->group(function () {
    Route::prefix('blog')->name('zenithalms.blog.')->group(function () {
        Route::get('/', [ZenithaLmsBlogController::class, 'index'])->name('index');
        Route::get('/search', [ZenithaLmsBlogController::class, 'search'])->name('search');
        Route::get('/recommendations', [ZenithaLmsBlogController::class, 'recommendations'])->name('recommendations');
        
        // Admin routes
        Route::middleware(['auth', 'role:admin'])->group(function () {
            Route::put('/admin/{id}', [ZenithaLmsBlogController::class, 'adminUpdate'])->name('admin.update');
            Route::delete('/admin/{id}', [ZenithaLmsBlogController::class, 'adminDestroy'])->name('admin.destroy');
        });
        
        // Author routes
        Route::middleware(['auth', 'role:instructor,admin'])->group(function () {
            Route::post('/', [ZenithaLmsBlogController::class, 'store'])->name('store');
            Route::put('/{id}', [ZenithaLmsBlogController::class, 'update'])->name('update');
            Route::delete('/{id}', [ZenithaLmsBlogController::class, 'destroy'])->name('destroy');
        });

        // Last, so the fixed addresses above win over a slug
        Route::get('/{slug}', [ZenithaLmsBlogController::class, 'show'])->name('show');
    });
});
