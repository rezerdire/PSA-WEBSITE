<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->text('description')->nullable();
            $table->date('event_date')->nullable();
            $table->date('deadline')->nullable();
            $table->string('location')->nullable();
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 2048)->nullable();
            $table->string('poster_path')->nullable();
            $table->string('poster_display_path')->nullable();
            $table->string('poster_alt')->nullable();
            $table->unsignedInteger('poster_width')->nullable();
            $table->unsignedInteger('poster_height')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('status', 16)->default('draft');
            $table->timestamps();
            $table->index(['status', 'is_featured', 'sort_order', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
