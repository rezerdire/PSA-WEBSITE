<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table): void {
            $table->id();
            $table->string('legacy_key')->nullable()->unique();
            $table->string('name');
            $table->string('code')->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('membership_types', function (Blueprint $table): void {
            $table->id();
            $table->string('legacy_key')->nullable()->unique();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->string('member_id_no')->unique();
            $table->string('source_old_id')->nullable()->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->string('prc_license_no')->nullable();
            $table->date('prc_license_expires_at')->nullable();
            $table->string('professional_title')->nullable();
            $table->string('specialty')->nullable();
            $table->string('official_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();
            $table->foreignId('chapter_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('membership_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('membership_status')->nullable();
            $table->text('fellow_details')->nullable();
            $table->decimal('cme_units', 10, 2)->nullable();
            $table->decimal('balance', 12, 2)->nullable();
            $table->string('source_status')->nullable();
            $table->unsignedInteger('profile_version')->default(1);
            $table->json('source_computed')->nullable();
            $table->timestamp('source_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('member_hospitals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('legacy_identity_key')->nullable()->unique();
            $table->timestamp('legacy_identity_verified_at')->nullable();
            $table->foreignId('legacy_identity_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('hospital_name');
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('member_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('disk');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreign('member_id')->references('id')->on('members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['member_id']);
        });
        Schema::dropIfExists('member_photos');
        Schema::dropIfExists('member_hospitals');
        Schema::dropIfExists('members');
        Schema::dropIfExists('membership_types');
        Schema::dropIfExists('chapters');
    }
};
