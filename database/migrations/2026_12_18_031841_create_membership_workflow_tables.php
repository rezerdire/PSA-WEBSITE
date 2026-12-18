<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_change_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 32)->default('pending')->index();
            $table->string('reason')->nullable();
            $table->unsignedInteger('original_profile_version');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reviewer_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('member_change_request_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('member_change_request_id')->constrained()->cascadeOnDelete();
            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('field_name', 128);
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('decision', 32)->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->index(['entity_type', 'entity_id', 'field_name'], 'member_change_items_entity_field_index');
        });

        Schema::create('sync_batches', function (Blueprint $table): void {
            $table->id();
            $table->string('direction', 16);
            $table->string('status', 32)->default('draft')->index();
            $table->foreignId('initiated_by')->constrained('users')->cascadeOnDelete();
            $table->string('source_reference')->nullable();
            $table->string('acknowledgement_reference')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sync_batch_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sync_batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_change_request_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('stable_identity')->nullable();
            $table->string('field_name', 128)->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->string('result_code')->nullable();
            $table->text('result_message')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();
            $table->index(['entity_type', 'entity_id'], 'sync_items_entity_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_batch_items');
        Schema::dropIfExists('sync_batches');
        Schema::dropIfExists('member_change_request_items');
        Schema::dropIfExists('member_change_requests');
    }
};
