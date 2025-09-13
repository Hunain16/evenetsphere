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
        Schema::table('media_gallery', function (Blueprint $table) {
            // Replace is_approved with status enum for better moderation control
            $table->dropColumn('is_approved');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_featured');
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media_gallery', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_reason']);
            $table->boolean('is_approved')->default(true)->after('is_featured');
        });
    }
};
