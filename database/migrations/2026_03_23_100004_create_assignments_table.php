<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('lesson_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
            $table->string('type')->default('essay');
            $table->decimal('max_points', 8, 2)->default(100.00);
            $table->datetime('due_date')->nullable();
            $table->datetime('submission_deadline')->nullable();
            $table->boolean('allow_late_submissions')->default(false);
            $table->decimal('late_submission_penalty', 5, 2)->default(0.00);
            $table->boolean('auto_grade')->default(false);
            $table->json('assignment_data')->nullable();
            $table->text('instructions')->nullable();
            $table->json('rubric')->nullable();
            $table->json('resources')->nullable();
            $table->boolean('is_published')->default(false);
            $table->datetime('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
