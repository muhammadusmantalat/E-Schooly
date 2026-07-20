<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('duration_days');
            $table->decimal('price_afn', 12, 2);
            $table->decimal('price_pkr', 12, 2);
            $table->unsignedInteger('max_students')->nullable();
            $table->unsignedInteger('max_branches')->nullable();
            $table->boolean('has_ai_assistant')->default(false);
            $table->boolean('has_advanced_analytics')->default(false);
            $table->boolean('is_recommended')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
