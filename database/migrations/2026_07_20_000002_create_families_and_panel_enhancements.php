<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('family_code')->nullable();
            $table->string('guardian_name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('cnic')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'family_code']);
            $table->index(['school_id', 'guardian_name']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('family_id')->nullable()->after('branch_id')->constrained()->nullOnDelete();
            $table->foreignId('school_class_id')->nullable()->after('section')->constrained('school_classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->after('school_class_id')->constrained()->nullOnDelete();
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->enum('staff_type', ['teacher', 'admin', 'accountant', 'other'])->default('teacher')->after('role_title');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('staff_type');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'sub_admin'])->default('super_admin')->after('currency');
            $table->json('permissions')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['role', 'permissions']);
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn(['staff_type', 'status']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('family_id');
            $table->dropConstrainedForeignId('school_class_id');
            $table->dropConstrainedForeignId('section_id');
        });

        Schema::dropIfExists('families');
    }
};
