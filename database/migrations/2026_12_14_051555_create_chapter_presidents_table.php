<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapter_presidents', function (Blueprint $table) {
            $table->id();
            $table->string('region', 32);
            $table->string('chapter_name');
            $table->string('president_name');
            $table->string('photo_path')->nullable();
            $table->boolean('is_regional_lead')->default(false);
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->index(['region', 'is_regional_lead', 'is_published', 'sort_order'], 'chapter_presidents_region_status_order_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapter_presidents');
    }
};
