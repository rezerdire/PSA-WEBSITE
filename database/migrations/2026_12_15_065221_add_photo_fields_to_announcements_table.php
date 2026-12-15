<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table): void {
            $table->string('photo_path')->nullable()->after('body');
            $table->string('photo_display_path')->nullable()->after('photo_path');
            $table->string('photo_alt')->nullable()->after('photo_display_path');
            $table->unsignedInteger('photo_width')->nullable()->after('photo_alt');
            $table->unsignedInteger('photo_height')->nullable()->after('photo_width');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table): void {
            $table->dropColumn(['photo_path', 'photo_display_path', 'photo_alt', 'photo_width', 'photo_height']);
        });
    }
};
