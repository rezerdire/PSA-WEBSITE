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
        Schema::table('chapter_presidents', function (Blueprint $table): void {
            $table->dropUnique('chapter_presidents_region_chapter_unique');
            $table->unique(
                ['leadership_term_id', 'region', 'chapter_name'],
                'chapter_presidents_term_region_chapter_unique',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chapter_presidents', function (Blueprint $table): void {
            $table->dropUnique('chapter_presidents_term_region_chapter_unique');
            $table->unique(['region', 'chapter_name'], 'chapter_presidents_region_chapter_unique');
        });
    }
};
