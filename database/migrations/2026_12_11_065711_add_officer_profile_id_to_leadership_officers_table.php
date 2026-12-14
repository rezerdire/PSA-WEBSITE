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
        Schema::table('leadership_officers', function (Blueprint $table): void {
            $table->unsignedBigInteger('officer_profile_id')->nullable()->after('id');
        });

        DB::table('leadership_officers')->orderBy('id')->get()->each(function (object $officer): void {
            $profileId = DB::table('officer_profiles')->insertGetId([
                'full_name' => $officer->full_name,
                'biography' => $officer->biography,
                'photo_path' => $officer->photo_path,
                'is_visible' => $officer->is_visible,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('leadership_officers')
                ->where('id', $officer->id)
                ->update(['officer_profile_id' => $profileId]);
        });

        Schema::table('leadership_officers', function (Blueprint $table): void {
            $table->foreign('officer_profile_id')->references('id')->on('officer_profiles')->cascadeOnDelete();
            $table->unsignedBigInteger('officer_profile_id')->nullable(false)->change();
            $table->dropColumn(['full_name', 'photo_path', 'biography']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leadership_officers', function (Blueprint $table): void {
            $table->dropForeign(['officer_profile_id']);
            $table->dropColumn('officer_profile_id');
            $table->string('full_name', 255)->nullable();
            $table->string('photo_path')->nullable();
            $table->text('biography')->nullable();
        });
    }
};
