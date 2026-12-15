<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table): void {
            $table->string('slug')->nullable()->after('title');
            $table->string('category')->default('Society update')->after('summary');
            $table->string('priority')->default('normal')->after('category');
            $table->boolean('is_featured')->default(false)->after('priority');
            $table->timestamp('expires_at')->nullable()->after('published_at');
            $table->index(['status', 'priority', 'is_featured', 'published_at', 'expires_at'], 'announcements_editorial_index');
        });

        DB::table('announcements')->orderBy('id')->get(['id', 'title'])->each(function (object $announcement): void {
            $slug = Str::slug($announcement->title) ?: "announcement-{$announcement->id}";
            DB::table('announcements')->where('id', $announcement->id)->update(['slug' => "{$slug}-{$announcement->id}"]);
        });

        Schema::table('announcements', function (Blueprint $table): void {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropIndex('announcements_editorial_index');
            $table->dropColumn(['slug', 'category', 'priority', 'is_featured', 'expires_at']);
        });
    }
};
