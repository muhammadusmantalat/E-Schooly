<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('name');
            $table->string('cnic', 30)->nullable()->after('phone');
            $table->string('whatsapp', 30)->nullable()->after('cnic');
            $table->string('subject')->nullable()->after('role_title');
            $table->decimal('pay', 12, 2)->nullable()->after('subject');
            $table->date('hire_date')->nullable()->after('pay');
            $table->text('address')->nullable()->after('hire_date');
            $table->text('note')->nullable()->after('address');
            $table->string('photo')->nullable()->after('note');
            $table->string('class_teacher')->nullable()->after('photo');
            $table->string('subjects_taught')->nullable()->after('class_teacher');
        });

        Schema::create('teacher_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->enum('type', ['payment', 'withdrawal', 'salary', 'loan'])->default('payment');
            $table->decimal('amount', 12, 2);
            $table->string('reason')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_transactions');

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'cnic',
                'whatsapp',
                'subject',
                'pay',
                'hire_date',
                'address',
                'note',
                'photo',
                'class_teacher',
                'subjects_taught',
            ]);
        });
    }
};
