<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_library_resources', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->foreignId('school_class_id')->nullable()->after('description')->constrained('school_classes')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->after('school_class_id')->constrained('subjects')->nullOnDelete();
            $table->unsignedInteger('views')->default(0)->after('downloads');
            $table->boolean('allow_download')->default(true)->after('views');
        });
    }

    public function down(): void
    {
        Schema::table('digital_library_resources', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_class_id');
            $table->dropConstrainedForeignId('subject_id');
            $table->dropColumn(['description', 'views', 'allow_download']);
        });
    }
};
