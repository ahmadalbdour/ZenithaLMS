<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('a_i_assistants')) {
            Schema::create('a_i_assistants', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->text('description')->nullable();
                $table->string('type')->default('tutor');
                $table->string('model_name')->nullable();
                $table->string('model_version')->nullable();
                $table->json('configuration')->nullable();
                $table->json('capabilities')->nullable();
                $table->string('status')->default('active');
                $table->foreignId('user_id')->nullable();
                $table->foreignId('course_id')->nullable();
                $table->integer('api_usage_limit')->nullable();
                $table->integer('api_usage_current')->default(0);
                $table->timestamp('last_used_at')->nullable();
                $table->boolean('is_public')->default(false);
                $table->json('metadata')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ai_conversations')) {
            Schema::create('ai_conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->foreignId('course_id')->nullable();
                $table->foreignId('lesson_id')->nullable();
                $table->foreignId('ai_assistant_id')->nullable();
                $table->string('session_id')->unique();
                $table->enum('type', ['tutor', 'content_generator', 'analyzer', 'translator'])->default('tutor');
                $table->json('conversation_history');
                $table->json('context_data')->nullable();
                $table->integer('message_count')->default(0);
                $table->decimal('satisfaction_score', 3, 2)->nullable();
                $table->timestamp('last_activity_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('ai_settings')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_conversations');
        Schema::dropIfExists('a_i_assistants');
    }
};
