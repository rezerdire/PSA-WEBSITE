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
        Schema::table('convention_attendees', function (Blueprint $table): void {
            $table->string('convention_key', 50)->default('annual-2026')->after('id');
            $table->dropUnique('convention_attendees_psa_id_unique');
            $table->unique(['convention_key', 'psa_id'], 'convention_attendees_convention_psa_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('convention_attendees', function (Blueprint $table): void {
            $table->dropUnique('convention_attendees_convention_psa_unique');
            $table->unique('psa_id', 'convention_attendees_psa_id_unique');
            $table->dropColumn('convention_key');
        });
    }
};
