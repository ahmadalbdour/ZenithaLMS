<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Services\DashboardRedirectService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Home page routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::redirect('/marketplace', '/ebooks')->name('marketplace');
Route::redirect('/tour', '/features');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::view('/privacy', 'privacy')->name('privacy');

// Dashboard routes
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// Dashboard API routes (admin only: these expose and modify all users and courses)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/api/dashboard/courses', [DashboardController::class, 'getCourses']);
    Route::get('/api/dashboard/users', [DashboardController::class, 'getUsers']);
    Route::get('/api/dashboard/analytics', [DashboardController::class, 'getAnalytics']);
    Route::post('/api/dashboard/courses', [DashboardController::class, 'storeCourse']);
    Route::post('/api/dashboard/users', [DashboardController::class, 'storeUser']);
    Route::delete('/api/dashboard/courses/{id}', [DashboardController::class, 'deleteCourse']);
    Route::delete('/api/dashboard/users/{id}', [DashboardController::class, 'deleteUser']);
});

// Also add a simple dashboard route for compatibility with existing navigation links
Route::get('/dashboard/simple', function () {
    return redirect()->route('dashboard');
})->name('dashboard.simple');

// Public profile route - accessible to all, redirects to login if not authenticated
Route::get('/profile', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return view('profile.simple');
})->name('profile.public');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Profile routes for all entities
    Route::get('/profile/user/{id?}', [ProfileController::class, 'userProfile'])->name('profile.user');
    Route::redirect('/profile/course/{slug}', '/courses/{slug}')->name('profile.course');
    Route::get('/profile/organization/{slug}', [ProfileController::class, 'organizationProfile'])->name('profile.organization');
    Route::get('/profile/department/{id}', [ProfileController::class, 'departmentProfile'])->name('profile.department');
    Route::get('/profile/branch/{id}', [ProfileController::class, 'branchProfile'])->name('profile.branch');
    Route::get('/profile/category/{slug}', [ProfileController::class, 'categoryProfile'])->name('profile.category');
    
    // API endpoints for profile data
    Route::put('/api/profile/update', [ProfileController::class, 'updateUserProfile'])->name('api.profile.update');
    Route::get('/api/profile/stats/{entityType}/{entityId}', [ProfileController::class, 'getProfileStats'])->name('api.profile.stats');
});

// Admin dashboard route for admin users
Route::get('/admin', function () {
    $user = Auth::user();
    
    if (!$user || !$user->isAdmin()) {
        return redirect()->route('dashboard');
    }
    
    return view('admin.central', compact('user'));
})
    ->name('admin')
    ->middleware('auth');

require __DIR__.'/auth.php';

// ZenithaLMS routes are now properly organized:
// - Central routes: routes/zenithalms-central.php (public catalog)
// - Tenant routes: routes/tenant.php → zenithalms-tenant.php (tenant-specific)
// - API routes: routes/api.php (API endpoints)
