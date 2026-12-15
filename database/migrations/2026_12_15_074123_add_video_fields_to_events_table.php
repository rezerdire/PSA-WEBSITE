<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->string('video_path')->nullable()->after('poster_height');
            $table->string('video_poster_path')->nullable()->after('video_path');
            $table->string('video_poster_display_path')->nullable()->after('video_poster_path');
            $table->string('video_alt')->nullable()->after('video_poster_display_path');
            $table->unsignedInteger('video_width')->nullable()->after('video_alt');
            $table->unsignedInteger('video_height')->nullable()->after('video_width');
            $table->index(['status', 'video_path', 'is_featured', 'event_date'], 'events_video_highlights_index');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->dropIndex('events_video_highlights_index');
            $table->dropColumn(['video_path', 'video_poster_path', 'video_poster_display_path', 'video_alt', 'video_width', 'video_height']);
        });
    }
};
