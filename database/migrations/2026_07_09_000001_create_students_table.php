<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('roll_no');
            $table->string('class');
            $table->string('section')->nullable();
            $table->date('date_of_birth');
            $table->string('religion');
            $table->enum('gender', ['male', 'female']);
            $table->date('fee_starts_from');
            $table->string('cnic')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_class')->nullable();
            $table->string('previous_result')->nullable();
            $table->string('reference')->nullable();
            $table->text('note')->nullable();
            $table->string('discount_type')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('admission_fee', 12, 2)->nullable();
            $table->decimal('fund', 12, 2)->nullable();
            $table->decimal('security', 12, 2)->nullable();
            $table->decimal('pending_dues', 12, 2)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'roll_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
