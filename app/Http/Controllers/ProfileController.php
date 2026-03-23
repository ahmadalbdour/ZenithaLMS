<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\MediaService;
use App\Models\User;
use App\Models\Course;
use App\Models\Organization;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private MediaService $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Update profile fields
        $validatedData = $request->validated();
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                $this->mediaService->deletePublic($user->avatar);
            }
            
            // Store new avatar using MediaService
            $avatar = $request->file('avatar');
            $avatarPath = $this->mediaService->storePublic(
                $avatar, 
                'users.avatar', 
                $user->avatar
            );
            $validatedData['avatar'] = $avatarPath;
        }

        // Handle password change
        if ($request->filled('new_password')) {
            $validatedData['password'] = bcrypt($validatedData['new_password']);
        }

        // Remove password fields from validated data (they're handled separately)
        unset($validatedData['current_password'], $validatedData['new_password'], $validatedData['new_password_confirmation']);

        // Update user profile
        $user->fill($validatedData);

        // Reset email verification if email changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Delete user avatar
        $this->mediaService->deletePublic($user->avatar);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display user profile with complete data
     */
    public function userProfile($id = null): View|JsonResponse
    {
        $user = $id ? User::findOrFail($id) : Auth::user();
        
        // Only authorize if viewing someone else's profile
        if ($id && $id != Auth::id()) {
            Gate::authorize('view', $user);
        }

        $user->load([
            'roles.permissions',
            'organization',
            'branch',
            'department',
            'enrollments.course' => function ($query) {
                $query->select('id', 'title', 'slug', 'thumbnail', 'instructor_id');
            },
            'enrollments' => function ($query) {
                $query->select('id', 'user_id', 'course_id', 'status', 'completed_at', 'progress_percentage');
            },
            'certificates.course',
            'assignments.submissions',
            'instructorCourses' => function ($query) {
                $query->select('id', 'title', 'slug', 'thumbnail', 'is_published', 'created_at');
            }
        ]);

        $stats = [
            'total_courses_enrolled' => $user->enrollments()->count(),
            'completed_courses' => $user->enrollments()->where('status', 'completed')->count(),
            'courses_instructed' => $user->instructorCourses()->count(),
            'certificates_earned' => $user->certificates()->count(),
            'total_assignments' => $user->assignments()->count(),
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'user' => $user,
                'stats' => $stats
            ]);
        }

        return view('profiles.user', compact('user', 'stats'));
    }

    /**
     * Display course profile with complete data
     */
    public function courseProfile($slug): View|JsonResponse
    {
        $course = Course::where('slug', $slug)
            ->with([
                'instructor',
                'category',
                'organization',
                'lessons' => function ($query) {
                    $query->orderBy('sort_order');
                },
                'enrollments.user',
                'assignments',
                'assessments',
                'certificates'
            ])
            ->firstOrFail();

        Gate::authorize('view', $course);

        $stats = [
            'total_lessons' => $course->lessons()->count(),
            'total_enrollments' => $course->enrollments()->count(),
            'completed_enrollments' => $course->enrollments()->where('status', 'completed')->count(),
            'total_assignments' => $course->assignments()->count(),
            'total_assessments' => $course->assessments()->count(),
            'average_rating' => $course->reviews()->avg('rating') ?? 0,
            'total_reviews' => $course->reviews()->count(),
        ];

        $enrollment = null;
        if (Auth::check()) {
            $enrollment = $course->enrollments()
                ->where('user_id', Auth::id())
                ->with('progress')
                ->first();
        }

        if (request()->expectsJson()) {
            return response()->json([
                'course' => $course,
                'stats' => $stats,
                'enrollment' => $enrollment,
                'is_enrolled' => $enrollment !== null
            ]);
        }

        return view('profiles.course', compact('course', 'stats', 'enrollment'));
    }

    /**
     * Display organization profile with complete data
     */
    public function organizationProfile($slug): View|JsonResponse
    {
        $organization = Organization::where('slug', $slug)
            ->with([
                'users' => function ($query) {
                    $query->select('id', 'name', 'email', 'avatar', 'role_id', 'organization_id')
                          ->with('roles');
                },
                'branches',
                'departments',
                'courses' => function ($query) {
                    $query->select('id', 'title', 'slug', 'thumbnail', 'instructor_id', 'organization_id')
                          ->where('is_published', true);
                }
            ])
            ->firstOrFail();

        Gate::authorize('view', $organization);

        $stats = [
            'total_users' => $organization->users()->count(),
            'total_branches' => $organization->branches()->count(),
            'total_departments' => $organization->departments()->count(),
            'total_courses' => $organization->courses()->count(),
            'active_courses' => $organization->courses()->where('is_published', true)->count(),
            'total_students' => $organization->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'student');
            })->count(),
            'total_instructors' => $organization->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'instructor');
            })->count(),
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'organization' => $organization,
                'stats' => $stats
            ]);
        }

        return view('profiles.organization', compact('organization', 'stats'));
    }

    /**
     * Display department profile with complete data
     */
    public function departmentProfile($id): View|JsonResponse
    {
        $department = Department::with([
            'organization',
            'users' => function ($query) {
                $query->select('id', 'name', 'email', 'avatar', 'department_id')
                      ->with('roles');
            },
            'courses' => function ($query) {
                $query->select('id', 'title', 'slug', 'thumbnail', 'department_id')
                      ->where('is_published', true);
            }
        ])->findOrFail($id);

        Gate::authorize('view', $department);

        $stats = [
            'total_users' => $department->users()->count(),
            'total_courses' => $department->courses()->count(),
            'active_courses' => $department->courses()->where('is_published', true)->count(),
            'total_students' => $department->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'student');
            })->count(),
            'total_instructors' => $department->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'instructor');
            })->count(),
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'department' => $department,
                'stats' => $stats
            ]);
        }

        return view('profiles.department', compact('department', 'stats'));
    }

    /**
     * Display branch profile with complete data
     */
    public function branchProfile($id): View|JsonResponse
    {
        $branch = Branch::with([
            'organization',
            'users' => function ($query) {
                $query->select('id', 'name', 'email', 'avatar', 'branch_id')
                      ->with('roles');
            },
            'departments',
            'courses' => function ($query) {
                $query->select('id', 'title', 'slug', 'thumbnail', 'branch_id')
                      ->where('is_published', true);
            }
        ])->findOrFail($id);

        Gate::authorize('view', $branch);

        $stats = [
            'total_users' => $branch->users()->count(),
            'total_departments' => $branch->departments()->count(),
            'total_courses' => $branch->courses()->count(),
            'active_courses' => $branch->courses()->where('is_published', true)->count(),
            'total_students' => $branch->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'student');
            })->count(),
            'total_instructors' => $branch->users()->whereHas('roles', function ($query) {
                $query->where('slug', 'instructor');
            })->count(),
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'branch' => $branch,
                'stats' => $stats
            ]);
        }

        return view('profiles.branch', compact('branch', 'stats'));
    }

    /**
     * Display category profile with complete data
     */
    public function categoryProfile($slug): View|JsonResponse
    {
        $category = Category::where('slug', $slug)
            ->with([
                'courses' => function ($query) {
                    $query->select('id', 'title', 'slug', 'thumbnail', 'category_id', 'instructor_id', 'price', 'is_free')
                          ->where('is_published', true)
                          ->with('instructor');
                },
                'subcategories'
            ])
            ->firstOrFail();

        $stats = [
            'total_courses' => $category->courses()->count(),
            'free_courses' => $category->courses()->where('is_free', true)->count(),
            'paid_courses' => $category->courses()->where('is_free', false)->count(),
            'total_enrollments' => $category->courses()->withCount('enrollments')->get()->sum('enrollments_count'),
            'average_price' => $category->courses()->where('is_free', false)->avg('price') ?? 0,
            'total_subcategories' => $category->subcategories()->count(),
        ];

        if (request()->expectsJson()) {
            return response()->json([
                'category' => $category,
                'stats' => $stats
            ]);
        }

        return view('profiles.category', compact('category', 'stats'));
    }

    /**
     * Update user profile (API endpoint)
     */
    public function updateUserProfile(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->mediaService->deletePublic($user->avatar);
            }
            $avatar = $request->file('avatar');
            $validated['avatar'] = $this->mediaService->storePublic($avatar, 'users.avatar', $user->avatar);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh()
        ]);
    }

    /**
     * Get profile statistics for dashboard
     */
    public function getProfileStats($entityType, $entityId): JsonResponse
    {
        switch ($entityType) {
            case 'user':
                $entity = User::findOrFail($entityId);
                Gate::authorize('view', $entity);
                
                return response()->json([
                    'enrollments' => $entity->enrollments()->count(),
                    'completions' => $entity->enrollments()->where('status', 'completed')->count(),
                    'certificates' => $entity->certificates()->count(),
                    'courses_instructed' => $entity->instructorCourses()->count(),
                ]);
                
            case 'course':
                $entity = Course::findOrFail($entityId);
                Gate::authorize('view', $entity);
                
                return response()->json([
                    'enrollments' => $entity->enrollments()->count(),
                    'completions' => $entity->enrollments()->where('status', 'completed')->count(),
                    'lessons' => $entity->lessons()->count(),
                    'assignments' => $entity->assignments()->count(),
                    'average_rating' => $entity->reviews()->avg('rating') ?? 0,
                ]);
                
            case 'organization':
                $entity = Organization::findOrFail($entityId);
                Gate::authorize('view', $entity);
                
                return response()->json([
                    'users' => $entity->users()->count(),
                    'courses' => $entity->courses()->count(),
                    'branches' => $entity->branches()->count(),
                    'departments' => $entity->departments()->count(),
                ]);
                
            default:
                return response()->json(['error' => 'Invalid entity type'], 400);
        }
    }
}
