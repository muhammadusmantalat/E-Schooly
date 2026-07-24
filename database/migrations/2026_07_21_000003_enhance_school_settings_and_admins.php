<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('whatsapp', 30)->nullable()->after('phone');
            $table->string('subdomain', 100)->nullable()->after('logo');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('currency');
            $table->json('settings')->nullable()->after('status');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('permissions');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['whatsapp', 'subdomain', 'status', 'settings']);
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['phone', 'status']);
        });
    }
};
