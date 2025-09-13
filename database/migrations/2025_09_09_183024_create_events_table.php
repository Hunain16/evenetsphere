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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('venue');
            $table->enum('category', ['cultural', 'technical', 'sports', 'workshop', 'seminar', 'other']);
            $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
            $table->integer('max_participants')->default(0);
            $table->integer('registered_count')->default(0);
            $table->decimal('registration_fee', 8, 2)->default(0.00);
            $table->text('requirements')->nullable();
            $table->string('banner_image')->nullable();
            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('registration_deadline')->nullable();
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
