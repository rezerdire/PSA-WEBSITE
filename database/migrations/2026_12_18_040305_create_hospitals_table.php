<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table): void {
            $table->id();
            $table->string('legacy_key')->unique();
            $table->string('name');
            $table->string('address')->nullable();
            $table->timestamps();
            $table->unique(['name', 'address']);
        });

        Schema::table('member_hospitals', function (Blueprint $table): void {
            $table->foreignId('hospital_id')->nullable()->after('member_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('member_hospitals', function (Blueprint $table): void {
            $table->dropForeign(['hospital_id']);
            $table->dropColumn('hospital_id');
        });
        Schema::dropIfExists('hospitals');
    }
};
