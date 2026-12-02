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
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();

            // Article information
            $table->string('title');
            $table->string('slug')->unique();

            $table->string('category')->default('Aviation');
            $table->string('label')->nullable();

            $table->string('excerpt', 1000)->nullable();
            $table->longText('content')->nullable();

            // Featured image
            $table->string('featured_image')->nullable();
            $table->string('image_original_name')->nullable();

            // Publishing status
            $table->enum('status', ['draft', 'published', 'archived'])
                ->default('draft');

            $table->timestamp('published_at')->nullable();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            // Author
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('category');
            $table->index('published_at');
            $table->index(['status', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
