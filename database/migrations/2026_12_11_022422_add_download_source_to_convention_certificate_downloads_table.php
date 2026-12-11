<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('convention_certificate_downloads', function (Blueprint $table) {
            $table->string('download_source', 20)->default('attendee')->after('convention_attendee_id');
        });
    }

    public function down(): void
    {
        Schema::table('convention_certificate_downloads', function (Blueprint $table) {
            $table->dropColumn('download_source');
        });
    }
};
