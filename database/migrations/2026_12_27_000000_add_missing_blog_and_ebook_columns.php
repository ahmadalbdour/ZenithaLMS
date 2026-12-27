<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Columns the Blog and Ebook models already read and write.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
            $table->json('seo_data')->nullable();
            $table->json('ai_summary')->nullable();
        });

        Schema::table('ebooks', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_downloadable')->default(true);
            $table->integer('view_count')->default(0);
            $table->json('ai_tags')->nullable();
            $table->json('metadata')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('blogs', fn (Blueprint $table) => $table->dropColumn(['is_featured', 'seo_data', 'ai_summary']));
        Schema::table('ebooks', fn (Blueprint $table) => $table->dropColumn(['is_featured', 'is_downloadable', 'view_count', 'ai_tags', 'metadata']));
    }
};
