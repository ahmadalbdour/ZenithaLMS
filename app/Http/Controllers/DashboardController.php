<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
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
    public function index(Request $request): View
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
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
            'total_revenue' => '$45,678', // This would come from actual payment data
            'growth_rate' => '+23%',
        ];
    }

    /**
     * Get recent activity
     */
    protected function getRecentActivity(): array
    {
        return [
            [
                'type' => 'user_registered',
                'message' => 'New user <strong>John Doe</strong> registered',
                'time' => '2 minutes ago',
                'icon' => 'user',
                'color' => 'green'
            ],
            [
                'type' => 'course_created',
                'message' => 'Course <strong>Advanced JavaScript</strong> was created',
                'time' => '1 hour ago',
                'icon' => 'course',
                'color' => 'blue'
            ],
            [
                'type' => 'assignment_submitted',
                'message' => 'Assignment <strong>Final Project</strong> was submitted',
                'time' => '3 hours ago',
                'icon' => 'assignment',
                'color' => 'purple'
            ],
        ];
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
        // Sample analytics data - in real implementation, this would come from actual data
        $analytics = [
            'enrollment_trend' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [65, 78, 90, 81, 96, 105]
            ],
            'completion_rate' => [
                'labels' => ['Course 1', 'Course 2', 'Course 3', 'Course 4'],
                'data' => [85, 92, 78, 88]
            ],
            'popular_courses' => [
                'Introduction to Web Development' => 45,
                'Advanced JavaScript' => 32,
                'PHP Fundamentals' => 28,
                'Database Design' => 22
            ]
        ];

        return response()->json($analytics);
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

            // Assign role if roles system is implemented
            if (method_exists($user, 'roles')) {
                $role = \App\Models\Role::where('name', $validated['role'])->first();
                if ($role) {
                    $user->roles()->attach($role->id);
                }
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
