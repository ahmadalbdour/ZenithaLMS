<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Assignment;
use App\Models\Certificate;
use App\Services\DashboardRedirectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Main dashboard entry point - show comprehensive dashboard
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        // This page is the admin console; everyone else has a dashboard of their own.
        if (! $user->isAdmin()) {
            if (! $user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->route(DashboardRedirectService::getDashboardRouteForUser($user));
        }

        // Get dashboard statistics
        $stats = $this->getDashboardStats();
        
        // Get recent activity
        $recentActivity = $this->getRecentActivity();

        return view('dashboard', compact('stats', 'recentActivity'));
    }

    /**
     * Get dashboard statistics
     */
    protected function getDashboardStats(): array
    {
        return [
            'total_courses' => Course::count(),
            'total_students' => User::whereHas('enrollments')->count(),
            'total_revenue' => '$'.number_format((float) Payment::where('status', 'completed')->sum('amount'), 2),
            'new_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
        ];
    }

    /**
     * Get recent activity
     */
    protected function getRecentActivity(): array
    {
        $users = User::latest()->take(5)->get()->map(fn ($user) => [
            'subject' => $user->name, 'action' => 'registered', 'at' => $user->created_at,
        ]);
        $courses = Course::latest()->take(5)->get()->map(fn ($course) => [
            'subject' => $course->title, 'action' => 'was created', 'at' => $course->created_at,
        ]);

        return $users->concat($courses)->sortByDesc('at')->take(5)->values()->all();
    }

    /**
     * Get courses data for dashboard
     */
    public function getCourses(): JsonResponse
    {
        $courses = Course::with(['instructor', 'enrollments'])
            ->withCount('enrollments')
            ->get()
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'instructor' => $course->instructor->name ?? 'Not Assigned',
                    'students' => $course->enrollments_count,
                    'status' => $course->is_published ? 'Active' : 'Draft',
                    'level' => $course->level ?? 'Beginner',
                    'created_at' => $course->created_at->format('M d, Y'),
                ];
            });

        return response()->json($courses);
    }

    /**
     * Get users data for dashboard
     */
    public function getUsers(): JsonResponse
    {
        $users = User::with('roles')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roles->first()->name ?? 'Student',
                    'status' => $user->is_active ? 'Active' : 'Inactive',
                    'avatar' => $user->avatar,
                    'created_at' => $user->created_at->format('M d, Y'),
                ];
            });

        return response()->json($users);
    }

    /**
     * Get analytics data
     */
    public function getAnalytics(): JsonResponse
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $courses = Course::withCount([
            'enrollments',
            'enrollments as completed_count' => fn ($query) => $query->where('status', 'completed'),
        ])->orderByDesc('enrollments_count')->take(4)->get();

        return response()->json([
            'enrollment_trend' => [
                'labels' => $months->map->format('M')->all(),
                'data' => $months->map(fn ($month) => Enrollment::whereBetween('created_at', [
                    $month, $month->copy()->endOfMonth(),
                ])->count())->all(),
            ],
            'completion_rate' => [
                'labels' => $courses->pluck('title')->all(),
                'data' => $courses->map(fn ($course) => $course->enrollments_count
                    ? (int) round($course->completed_count / $course->enrollments_count * 100)
                    : 0)->all(),
            ],
            'popular_courses' => $courses->pluck('enrollments_count', 'title')->all(),
        ]);
    }

    /**
     * Store new course
     */
    public function storeCourse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|in:beginner,intermediate,advanced',
        ]);

        try {
            $course = Course::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'level' => $validated['level'],
                'instructor_id' => Auth::id(),
                'is_published' => true,
                'slug' => \Str::slug($validated['title']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Course created successfully',
                'course' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create course: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store new user
     */
    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:student,instructor,admin',
            'password' => 'required|min:8',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'is_active' => true,
            ]);

            $role = \App\Models\Role::where('slug', $validated['role'])->first();
            if ($role) {
                // role_id is what User::hasRole() and the role middleware read
                $user->update(['role_id' => $role->id]);
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete course
     */
    public function deleteCourse($id): JsonResponse
    {
        try {
            $course = Course::findOrFail($id);
            $course->delete();

            return response()->json([
                'success' => true,
                'message' => 'Course deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete course: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user
     */
    public function deleteUser($id): JsonResponse
    {
        try {
            $user = User::findOrFail($id);

            if ($user->is(Auth::user())) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account here',
                ], 422);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Redirect user to appropriate dashboard based on role
     */
    protected function redirectByRole(User $user): RedirectResponse
    {
        // This method seems to be unused, keeping for compatibility
        return redirect()->route('dashboard');
    }
}
