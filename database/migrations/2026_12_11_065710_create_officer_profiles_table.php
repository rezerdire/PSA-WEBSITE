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
        Schema::create('officer_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 255);
            $table->string('credentials', 255)->nullable();
            $table->string('specialization', 255)->nullable();
            $table->string('affiliation', 255)->nullable();
            $table->text('biography')->nullable();
            $table->json('education_and_training')->nullable();
            $table->json('professional_experience')->nullable();
            $table->json('certifications')->nullable();
            $table->json('awards')->nullable();
            $table->json('publications')->nullable();
            $table->json('memberships')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->boolean('is_visible')->default(false);
            $table->boolean('cv_is_visible')->default(false);
            $table->boolean('education_is_visible')->default(true);
            $table->boolean('experience_is_visible')->default(true);
            $table->boolean('certifications_are_visible')->default(true);
            $table->boolean('awards_are_visible')->default(true);
            $table->boolean('publications_are_visible')->default(true);
            $table->boolean('memberships_are_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officer_profiles');
    }
};
