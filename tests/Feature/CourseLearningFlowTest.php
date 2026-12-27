<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CourseLearningFlowTest extends TestCase
{
    private function course(array $attributes = []): Course
    {
        return Course::factory()->create($attributes + ['is_published' => true, 'is_free' => true, 'price' => 0]);
    }

    private function lesson(Course $course, int $order): int
    {
        return DB::table('lessons')->insertGetId([
            'course_id' => $course->id, 'title' => "Lesson {$order}", 'slug' => "lesson-{$course->id}-{$order}",
            'content' => "Body {$order}", 'type' => 'text', 'is_published' => true, 'sort_order' => $order,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_student_enrolls_in_a_free_course_and_finishes_it(): void
    {
        $course = $this->course();
        $first = $this->lesson($course, 1);
        $second = $this->lesson($course, 2);
        $student = User::factory()->create();

        $this->actingAs($student)->post(route('zenithalms.courses.enroll', $course->slug))
            ->assertRedirect(route('zenithalms.courses.learn', $course->slug));

        $this->get(route('zenithalms.courses.learn', $course->slug))->assertOk()->assertSee('Lesson 1');

        $this->post(route('zenithalms.courses.complete', [$course->slug, $first]))->assertRedirect();
        $enrollment = Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->firstOrFail();
        $this->assertEquals(50, $enrollment->progress_percentage);

        $this->post(route('zenithalms.courses.complete', [$course->slug, $second]))->assertRedirect();
        $this->assertEquals(100, $enrollment->fresh()->progress_percentage);
        $this->assertSame('completed', $enrollment->fresh()->status);
    }

    public function test_paid_course_is_not_opened_without_payment(): void
    {
        config(['zenithalms.payment.simulate' => false]);
        $course = $this->course(['is_free' => false, 'price' => 50]);
        $student = User::factory()->create();

        $this->actingAs($student)->post(route('zenithalms.courses.enroll', $course->slug));

        $this->assertDatabaseMissing('enrollments', ['user_id' => $student->id, 'course_id' => $course->id]);
    }

    public function test_lessons_are_closed_to_guests_and_students_who_did_not_enroll(): void
    {
        $course = $this->course();
        $lesson = $this->lesson($course, 1);

        $this->get(route('zenithalms.courses.learn', $course->slug))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('zenithalms.courses.learn', $course->slug))
            ->assertRedirect(route('zenithalms.courses.show', $course->slug));
        $this->post(route('zenithalms.courses.complete', [$course->slug, $lesson]))->assertForbidden();
    }

    public function test_unpublished_course_cannot_be_opened_or_enrolled_in(): void
    {
        $course = $this->course(['is_published' => false]);
        $this->actingAs(User::factory()->create());

        $this->get(route('zenithalms.courses.show', $course->slug))->assertNotFound();
        $this->post(route('zenithalms.courses.enroll', $course->slug))->assertNotFound();
    }
}
