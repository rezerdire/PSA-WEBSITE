<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('chapter_presidents', function (Blueprint $table): void {
            $table->foreignId('leadership_term_id')
                ->nullable()
                ->after('id')
                ->constrained('leadership_terms')
                ->nullOnDelete();

            $table->index(['leadership_term_id', 'region', 'is_regional_lead', 'is_published', 'sort_order'], 'chapter_presidents_term_region_status_order_index');
        });

        $publishedTermId = DB::table('leadership_terms')
            ->where('status', 'published')
            ->value('id');

        if ($publishedTermId) {
            DB::table('chapter_presidents')
                ->whereNull('leadership_term_id')
                ->update(['leadership_term_id' => $publishedTermId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chapter_presidents', function (Blueprint $table): void {
            $table->dropIndex('chapter_presidents_term_region_status_order_index');
            $table->dropConstrainedForeignId('leadership_term_id');
        });
    }
};
