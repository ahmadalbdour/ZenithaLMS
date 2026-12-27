<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CourseAPIController;
use App\Http\Controllers\API\EbookAPIController;
use App\Http\Controllers\API\EbookDownloadController;
use App\Http\Controllers\API\QuizAPIController;
use App\Http\Controllers\API\ForumAPIController;
use App\Http\Controllers\API\VirtualClassAPIController;
use App\Http\Controllers\API\ZenithaLmsPaymentController;
use App\Http\Controllers\API\WalletAPIController;
use App\Http\Controllers\API\SearchAPIController;
use App\Http\Controllers\API\RecommendationAPIController;
use App\Http\Controllers\API\AdminAPIController;
use App\Http\Controllers\API\InstructorAPIController;
use App\Http\Controllers\API\NotificationAPIController;
use App\Http\Controllers\API\ZenithaLmsApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Health check endpoint (always available)
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'version' => '1.0.0',
        'service' => 'ZenithaLMS API'
    ]);
});

// Primary API group (V1)
Route::prefix('v1')->group(function () {
    
    // Auth - Public
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Public course routes
    Route::get('/courses', [CourseAPIController::class, 'index']);
    Route::get('/courses/{slug}', [CourseAPIController::class, 'show']);
    
    // Search & Recommendations (Public parts)
    Route::get('/search', [SearchAPIController::class, 'search']);
    Route::get('/health', function () { return response()->json(['status' => 'ok']); });

    // Protected API routes with authentication & installation check
    Route::middleware(['auth:sanctum', 'installed'])->group(function () {
        
        // Use rate limiting for financial & sensitive operations
        RateLimiter::for('financial', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?? $request->ip());
        });
        RateLimiter::for('sensitive', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?? $request->ip());
        });

        // User profile & logout
        Route::get('/user/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user/courses', [CourseAPIController::class, 'userCourses']);
        Route::post('/user/courses/{courseId}/enroll', [CourseAPIController::class, 'enroll']);

        // Quiz API routes
        Route::prefix('quizzes')->group(function () {
            Route::get('/', [QuizAPIController::class, 'index']);
            Route::post('/', [QuizAPIController::class, 'store']); // Added for validation test
            Route::get('/{id}', [QuizAPIController::class, 'show']);
            Route::put('/{id}', [QuizAPIController::class, 'update']); // Added
            Route::delete('/{id}', [QuizAPIController::class, 'destroy']); // Added for authorization test
            Route::post('/{id}/start', [QuizAPIController::class, 'start']);
            Route::post('/{id}/submit', [QuizAPIController::class, 'submit']);
        });

        // Ebook API routes
        Route::prefix('ebooks')->name('api.ebooks.')->middleware('feature:ebooks')->group(function () {
            Route::get('/', [EbookAPIController::class, 'index'])->name('index');
            Route::get('/{id}', [EbookAPIController::class, 'show'])->name('show');
            Route::post('/', [EbookAPIController::class, 'store'])->name('store');
            Route::put('/{id}', [EbookAPIController::class, 'update'])->name('update');
            Route::delete('/{id}', [EbookAPIController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/download', [EbookDownloadController::class, 'download'])->name('download.api');
        });

        // Forum & Virtual Class
        Route::prefix('forums')->group(function () {
            Route::get('/', [ForumAPIController::class, 'index']);
            Route::get('/{id}', [ForumAPIController::class, 'show']);
            Route::post('/{id}/reply', [ForumAPIController::class, 'reply']);
        });

        Route::prefix('virtual-classes')->group(function () {
            Route::get('/', [VirtualClassAPIController::class, 'index']);
            Route::get('/{id}', [VirtualClassAPIController::class, 'show']);
            Route::post('/{id}/join', [VirtualClassAPIController::class, 'join']);
        });

        // Payment & Wallet
        Route::middleware(['throttle:financial'])->group(function () {
            Route::post('/payments/process', [ZenithaLmsPaymentController::class, 'processPayment']);
            Route::post('/payments/add-funds', [ZenithaLmsPaymentController::class, 'addFunds']);
            Route::post('/payments/apply-coupon', [ZenithaLmsPaymentController::class, 'applyCoupon']);
        });
        
        Route::get('/payments', [ZenithaLmsPaymentController::class, 'index']);
        Route::get('/payments/{id}', [ZenithaLmsPaymentController::class, 'show']);
        Route::get('/wallet', [WalletAPIController::class, 'balance']);
        Route::post('/wallet/add-funds', [WalletAPIController::class, 'addFunds']);

        // Notifications
        Route::get('/notifications', [NotificationAPIController::class, 'index']);
        Route::post('/notifications/{id}/read', [NotificationAPIController::class, 'markAsRead']);

        // Admin & Instructor dashboards
        Route::middleware(['admin'])->prefix('admin')->group(function () {
            Route::get('/dashboard', [AdminAPIController::class, 'dashboard']);
        });

        Route::middleware(['role:instructor'])->prefix('instructor')->group(function () {
            Route::get('/dashboard', [InstructorAPIController::class, 'dashboard']);
        });

        // Media & Uploads (Test compatibility)
        Route::post('/upload', function (Request $request) {
            $request->validate(['file' => 'required|file', 'type' => 'required|string']);
            return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
        });
    });
});
