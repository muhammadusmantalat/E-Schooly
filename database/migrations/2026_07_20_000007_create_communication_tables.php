<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('title');
            $table->longText('body');
            $table->enum('type', ['general', 'fee', 'exam', 'event', 'urgent'])->default('general');
            $table->json('channels')->nullable();
            $table->unsignedInteger('recipients_count')->default(0);
            $table->unsignedInteger('emails_sent')->default(0);
            $table->unsignedInteger('whatsapp_sent')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->enum('status', ['draft', 'sent', 'scheduled'])->default('draft');
            $table->timestamps();
        });

        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_date')->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamps();
        });

        Schema::create('chat_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->enum('participant_type', ['family', 'student', 'teacher', 'admin'])->default('family');
            $table->unsignedBigInteger('participant_id');
            $table->string('participant_name');
            $table->string('participant_phone')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'participant_type', 'participant_id'], 'chat_threads_participant_idx');
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_thread_id')->constrained()->cascadeOnDelete();
            $table->enum('sender_type', ['admin', 'teacher', 'family', 'system'])->default('admin');
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->longText('body');
            $table->json('attachments')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['chat_thread_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_threads');
        Schema::dropIfExists('todos');
        Schema::dropIfExists('announcements');
    }
};
