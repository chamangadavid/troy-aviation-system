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

            // Basic event information
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();

            // Event content
            $table->text('description');
            $table->longText('content')->nullable();

            // Featured image
            $table->string('featured_image')->nullable();
            $table->string('image_original_name')->nullable();

            // Event schedule
            $table->date('start_date');
            $table->date('end_date');

            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Venue information
            $table->string('venue')->nullable();

            // Registration and visitor action
            $table->string('registration_url')->nullable();
            $table->string('action_label')->default('View Event');

            // Publishing information
            $table->enum('status', [
                'draft',
                'published',
                'archived',
            ])->default('draft');

            // Featured event on the public page
            $table->boolean('featured')->default(false);

            // Display ordering
            $table->unsignedInteger('sort_order')->default(0);

            // Administrator who created the event
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Useful query indexes
            $table->index(['status', 'start_date']);
            $table->index(['featured', 'status']);
            $table->index('category');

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
