<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('member_id')->nullable()->unique()->after('id');
            $table->string('account_status', 32)->default('active')->after('password');
            $table->timestamp('suspended_at')->nullable()->after('account_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['member_id']);
            $table->dropColumn(['member_id', 'account_status', 'suspended_at']);
        });
    }
};
