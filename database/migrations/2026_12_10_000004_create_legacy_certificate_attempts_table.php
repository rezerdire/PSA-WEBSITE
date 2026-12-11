<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legacy_certificate_attempts', function (Blueprint $table) {
            $table->unsignedBigInteger('legacy_id')->primary();
            $table->string('psa_id', 100);
            $table->string('psa_id_normalized', 100);
            $table->string('attendee_name')->nullable();
            $table->string('action', 50);
            $table->string('status', 50);
            $table->string('failure_stage', 100)->nullable();
            $table->string('source_created_at', 19)->index();
            $table->string('source_updated_at', 19);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legacy_certificate_attempts');
    }
};
