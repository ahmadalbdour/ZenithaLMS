<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\ZenithaLmsBlogController;

/*
|--------------------------------------------------------------------------
| ZenithaLMS Central Routes (Public-Facing)
|--------------------------------------------------------------------------
|
| These routes are publicly accessible and should work on the central domain.
| They include course catalog, blog, ebooks, and other public content.
|
*/

// ZenithaLMS: Courses Routes (Public Catalog)
Route::prefix('courses')->name('zenithalms.courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/{slug}', [CourseController::class, 'show'])->name('show');
    Route::middleware('auth')->group(function () {
        Route::post('/{course:slug}/enroll', [CourseController::class, 'enroll'])->name('enroll');
        Route::get('/{course:slug}/learn/{lesson?}', [CourseController::class, 'learn'])->whereNumber('lesson')->name('learn');
        Route::post('/{course:slug}/learn/{lesson}/complete', [CourseController::class, 'complete'])->whereNumber('lesson')->name('complete');
    });
});

// Ebook and blog pages are defined in app/Modules/{Ebooks,Blog}/routes.php

// ZenithaLMS: Blog Routes (Public Blog)
Route::prefix('blog')->name('zenithalms.blog.')->group(function () {
    Route::post('/', [ZenithaLmsBlogController::class, 'store'])->name('store')->middleware('auth');
    Route::put('/{blog}', [ZenithaLmsBlogController::class, 'update'])->name('update')->middleware('auth');
    Route::delete('/{blog}', [ZenithaLmsBlogController::class, 'destroy'])->name('destroy')->middleware('auth');
});


// ZenithaLMS: Virtual Class Routes (Public Catalog)
Route::prefix('virtual-class')->name('zenithalms.virtual-class.')->group(function () {
    Route::get('/', [App\Http\Controllers\Frontend\ZenithaLmsVirtualClassController::class, 'index'])->name('index');
    Route::get('/{id}', [App\Http\Controllers\Frontend\ZenithaLmsVirtualClassController::class, 'show'])->name('show');
});
