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
        Schema::create('leadership_officers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('leadership_term_id')->constrained()->cascadeOnDelete();
            $table->foreignId('leadership_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('leadership_officers')->nullOnDelete();
            $table->string('full_name', 255);
            $table->string('position', 150);
            $table->string('photo_path')->nullable();
            $table->string('region', 150)->nullable();
            $table->text('biography')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->index(['leadership_term_id', 'sort_order']);
            $table->index(['leadership_category_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leadership_officers');
    }
};
