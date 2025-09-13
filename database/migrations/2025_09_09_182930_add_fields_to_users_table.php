<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile', 15)->nullable()->after('email');
            $table->string('department', 100)->nullable()->after('mobile');
            $table->string('enrollment_no', 50)->nullable()->after('department');
            $table->enum('role', ['visitor', 'participant', 'organizer', 'admin'])->default('visitor')->after('enrollment_no');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'department', 'enrollment_no', 'role', 'is_active', 'last_login_at']);
        });
    }
};
