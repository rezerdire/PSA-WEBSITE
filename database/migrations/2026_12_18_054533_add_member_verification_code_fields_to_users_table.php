<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('verification_code_hash')->nullable()->after('email_verified_at');
            $table->dateTime('verification_code_expires_at')->nullable()->after('verification_code_hash');
            $table->unsignedTinyInteger('verification_code_attempts')->default(0)->after('verification_code_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['verification_code_hash', 'verification_code_expires_at', 'verification_code_attempts']);
        });
    }
};
