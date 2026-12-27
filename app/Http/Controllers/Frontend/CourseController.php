<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\StudentProgress;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        try {
            $courses = Course::with(['category', 'instructor'])
                ->withCount(['lessons', 'enrollments'])
                ->where('is_published', true)
                ->when($request->string('search')->trim()->value(), fn ($query, $search) => $query->where(fn ($q) => $q
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
                ->when($request->input('category'), fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
                ->when($request->input('level'), fn ($query, $level) => $query->where('level', $level))
                ->when(in_array($request->input('price_type'), ['free', 'paid'], true), fn ($query) => $query->where('is_free', $request->input('price_type') === 'free'));

            match ($request->input('sort')) {
                'price_asc' => $courses->orderBy('price'),
                'price_desc' => $courses->orderByDesc('price'),
                'featured' => $courses->orderByDesc('is_featured')->latest(),
                default => $courses->latest(),
            };
            $courses = $courses->paginate(12)->withQueryString();

            // Get categories for filter dropdown
            $categories = \App\Models\Category::where('is_active', true)
                ->orderBy('name')
                ->get();

            return view('courses.index', compact('courses', 'categories'));
        } catch (\Exception $e) {
            // Log error and return empty view
            report($e);
            abort(503, 'The course catalog is not available right now.');
        }
    }

    /**
     * Display the specified course.
     */
    public function show($slug)
    {
        try {
            // Fetch course with eager loading
            $course = Course::with(['category', 'instructor'])
                ->withCount(['lessons', 'enrollments'])
                ->where('slug', $slug)
                ->where('is_published', true)
                ->firstOrFail();

            // Get lessons for display
            $lessons = $course->lessons()
                ->select('id', 'title', 'description', 'sort_order', 'duration_minutes', 'is_published')
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get();

            // Check if user is enrolled
            $isEnrolled = false;
            $user = Auth::user();
            if ($user) {
                $isEnrolled = $course->enrollments()
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['active', 'completed'])
                    ->exists();
            }

            return view('courses.show', compact('course', 'lessons', 'isEnrolled'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Course not found - return friendly 404
            abort(404, 'Course not found');
        } catch (\Exception $e) {
            // Any other error - return 404 to avoid 500s
            abort(404, 'Course not available');
        }
    }

    /**
     * Enroll the signed-in user. Free courses enroll at once; paid ones are
     * charged to the wallet.
     */
    public function enroll(Course $course, PaymentService $payments): RedirectResponse
    {
        abort_unless($course->is_published, 404);

        $result = $payments->processCoursePayment(Auth::user(), $course->id, ['payment_method' => 'wallet']);

        return $result['success']
            ? redirect()->route('zenithalms.courses.learn', $course->slug)->with('success', $result['message'])
            : redirect()->route('zenithalms.courses.show', $course->slug)->with('error', $result['message']);
    }

    /**
     * Show a lesson to an enrolled student (the next unfinished one by default).
     */
    public function learn(Course $course, ?int $lesson = null)
    {
        $enrollment = $this->enrollmentFor($course);
        if (! $enrollment) {
            return redirect()->route('zenithalms.courses.show', $course->slug)->with('error', 'Enroll in this course to open its lessons.');
        }

        $lessons = $course->lessons()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
        $completed = $this->completedLessonIds($course);
        $current = $lesson
            ? $lessons->firstWhere('id', $lesson) ?? abort(404)
            : $lessons->first(fn ($item) => ! $completed->contains($item->id)) ?? $lessons->first();

        return view('courses.learn', compact('course', 'lessons', 'completed', 'current', 'enrollment'));
    }

    /**
     * Mark a lesson as done and update the course progress.
     */
    public function complete(Course $course, int $lesson): RedirectResponse
    {
        $enrollment = $this->enrollmentFor($course) ?? abort(403);
        $lessons = $course->lessons()->where('is_published', true)->pluck('id');
        abort_unless($lessons->contains($lesson), 404);

        StudentProgress::updateOrCreate(
            ['user_id' => Auth::id(), 'course_id' => $course->id, 'lesson_id' => $lesson],
            ['status' => 'completed', 'completion_percentage' => 100, 'completed_at' => now()]
        );

        $percentage = round($this->completedLessonIds($course)->intersect($lessons)->count() / $lessons->count() * 100, 2);
        $enrollment->update([
            'progress_percentage' => $percentage,
            'status' => $percentage >= 100 ? 'completed' : 'active',
            'completed_at' => $percentage >= 100 ? now() : null,
            'last_accessed_at' => now(),
        ]);

        return redirect()->route('zenithalms.courses.learn', $course->slug)
            ->with('success', $percentage >= 100 ? 'Well done! You completed this course.' : 'Lesson completed.');
    }

    private function enrollmentFor(Course $course): ?Enrollment
    {
        return $course->enrollments()->where('user_id', Auth::id())->whereIn('status', ['active', 'completed'])->first();
    }

    private function completedLessonIds(Course $course)
    {
        return StudentProgress::where('user_id', Auth::id())->where('course_id', $course->id)
            ->whereNotNull('lesson_id')->where('status', 'completed')->pluck('lesson_id')->unique();
    }
}
