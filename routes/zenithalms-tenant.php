<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\ZenithaLmsEbookController;
use App\Http\Controllers\Frontend\ZenithaLmsBlogController;
use App\Http\Controllers\Frontend\ZenithaLmsPaymentController;
use App\Http\Controllers\CourseBuilderController;

/*
|--------------------------------------------------------------------------
| ZenithaLMS Tenant Routes (Tenant-Specific)
|--------------------------------------------------------------------------
|
| These routes require tenant context and should only work within tenant domains.
| They include user-specific content, admin management, and tenant-scoped features.
|
*/

// ZenithaLMS: Course Builder (Tenant-Specific)
Route::prefix('courses/builder')->name('courses.builder.')->middleware(['auth', 'feature:course_builder_v2'])->group(function () {
    Route::get('/{course}', [CourseBuilderController::class, 'edit'])->name('edit');
    Route::post('/{course}/structure', [CourseBuilderController::class, 'updateStructure'])->name('structure');
    Route::post('/{course}/lesson', [CourseBuilderController::class, 'addLesson'])->name('lesson.add');
    Route::post('/{course}/quiz', [CourseBuilderController::class, 'addQuiz'])->name('quiz.add');
    Route::post('/{course}/{type}/{id}', [CourseBuilderController::class, 'updateItem'])->name('item.update');
    Route::delete('/{course}/{type}/{id}', [CourseBuilderController::class, 'deleteItem'])->name('item.delete');
});

// ZenithaLMS: Dashboard Routes (Tenant-Specific)
Route::prefix('dashboard')->name('zenithalms.tenant.dashboard.')->middleware('auth')->group(function () {
    Route::get('/student', function () {
        $user = auth()->user();
        $stats = [
            'enrolled_courses' => $user->enrolledCourses()->count(),
            'completed_courses' => $user->completedCourses()->count(),
            'progress_summary' => $user->getProgressStats(),
            'unread_notifications' => $user->unreadNotifications()->count(),
            'current_courses' => $user->enrolledCourses()->get(),
        ];
        return view('zenithalms.dashboard.student', compact('user', 'stats'));
    })->name('student')->middleware('role:student|admin');

    Route::get('/instructor', function () {
        $user = auth()->user();
        $stats = [
            'total_courses' => $user->courses()->count(),
            'active_courses' => $user->courses()->where('is_published', true)->count(),
            'total_students' => $user->courses()->withCount('enrollments')->get()->sum('enrollments_count'),
            'total_revenue' => \App\Models\Payment::whereIn('course_id', $user->courses()->pluck('id'))->completed()->sum('amount'),
            'recent_courses' => $user->courses()->withCount('enrollments')->latest()->take(10)->get(),
        ];
        return view('zenithalms.dashboard.instructor', compact('user', 'stats'));
    })->name('instructor')->middleware('role:instructor|admin');

    Route::get('/admin', function () {
        return view('zenithalms.dashboard.admin');
    })->name('admin')->middleware('role:admin');

    Route::get('/organization', function () {
        $user = auth()->user();
        $organization = $user->organization;
        if (! $organization) {
            return redirect()->route('dashboard')->with('error', 'Your account is not linked to an organization.');
        }
        $stats = [
            'total_users' => $organization->users()->count(),
            'total_courses' => $organization->courses()->count(),
            'active_courses' => $organization->courses()->where('is_published', true)->count(),
            'total_students' => $organization->courses()->withCount('enrollments')->get()->sum('enrollments_count'),
            'recent_courses' => $organization->courses()->withCount('enrollments')->latest()->take(10)->get(),
        ];
        return view('zenithalms.dashboard.organization', compact('user', 'stats'));
    })->name('organization')->middleware('role:organization|admin');
});

// ZenithaLMS: Payment Routes (Tenant-Specific)
Route::prefix('payment')->name('zenithalms.tenant.payment.')->middleware('auth')->group(function () {
    Route::post('/process', [ZenithaLmsPaymentController::class, 'processPayment'])->name('process');
    Route::get('/history', [ZenithaLmsPaymentController::class, 'history'])->name('history');
    Route::get('/wallet', [ZenithaLmsPaymentController::class, 'wallet'])->name('wallet');
    Route::post('/add-funds', [ZenithaLmsPaymentController::class, 'addFunds'])->name('add-funds');
    Route::post('/apply-coupon', [ZenithaLmsPaymentController::class, 'applyCoupon'])->name('apply-coupon');
});

// ZenithaLMS: Ebook Management (Tenant-Specific)
Route::prefix('ebooks')->name('zenithalms.tenant.ebooks.')->middleware('feature:ebooks')->group(function () {
    // User ebook management
    Route::post('/', [ZenithaLmsEbookController::class, 'store'])->name('store')->middleware('auth');
    Route::put('/{id}', [ZenithaLmsEbookController::class, 'update'])->name('update')->middleware('auth');
    Route::delete('/{id}', [ZenithaLmsEbookController::class, 'destroy'])->name('destroy')->middleware('auth');

    // User interactions
    Route::post('/{ebookId}/favorite', [ZenithaLmsEbookController::class, 'addToFavorites'])->name('favorite')->middleware('auth');
    Route::delete('/{ebookId}/favorite', [ZenithaLmsEbookController::class, 'removeFromFavorites'])->name('unfavorite')->middleware('auth');
    Route::get('/{ebookId}/download', [ZenithaLmsEbookController::class, 'download'])->name('download')->middleware('auth');

    // Admin ebook routes
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
        Route::put('/{id}', [ZenithaLmsEbookController::class, 'adminUpdate'])->name('admin.update')->middleware('auth');
        Route::delete('/{id}', [ZenithaLmsEbookController::class, 'adminDestroy'])->name('admin.destroy')->middleware('auth');
        Route::post('/{id}/toggle-featured', [ZenithaLmsEbookController::class, 'toggleFeatured'])->name('toggle-featured');
    });
});

// ZenithaLMS: Blog Management (Tenant-Specific)
Route::prefix('blog')->name('zenithalms.tenant.blog.')->group(function () {
    // User blog management
    Route::put('/{id}', [ZenithaLmsBlogController::class, 'update'])->name('update')->middleware('auth');
    Route::delete('/{id}', [ZenithaLmsBlogController::class, 'destroy'])->name('destroy')->middleware('auth');

    // Admin blog routes
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
        Route::put('/{id}', [ZenithaLmsBlogController::class, 'adminUpdate'])->name('admin.update')->middleware('auth');
        Route::delete('/{id}', [ZenithaLmsBlogController::class, 'adminDestroy'])->name('admin.destroy')->middleware('auth');
    });
});

// ZenithaLMS: Search (Tenant-Specific)
Route::get('/search', [App\Http\Controllers\Frontend\ZenithaLmsSearchController::class, 'search'])->name('search');

// ZenithaLMS: Notifications (Tenant-Specific)
Route::prefix('notifications')->name('zenithalms.tenant.notifications.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\Frontend\ZenithaLmsNotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [App\Http\Controllers\Frontend\ZenithaLmsNotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [App\Http\Controllers\Frontend\ZenithaLmsNotificationController::class, 'markAllAsRead'])->name('read-all');
});