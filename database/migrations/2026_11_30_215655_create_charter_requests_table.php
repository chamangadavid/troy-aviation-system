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
        Schema::create('charter_requests', function (Blueprint $table) {
            $table->id();

            // Request identification
            $table->string('request_reference')->unique();

            // Charter details
            $table->enum('charter_type', ['passenger', 'cargo']);
            $table->string('trip_type')->nullable();

            $table->string('departure_location');
            $table->string('destination_location');

            $table->date('departure_date');
            $table->date('return_date')->nullable();

            // Passenger charter
            $table->unsignedInteger('passenger_count')->nullable();

            // Cargo charter
            $table->text('cargo_description')->nullable();
            $table->decimal('cargo_weight_kg', 12, 2)->nullable();
            $table->string('cargo_dimensions')->nullable();
            $table->unsignedInteger('cargo_package_count')->nullable();

            // Aircraft preference
            $table->string('preferred_aircraft')->nullable();

            // Customer information
            $table->string('full_name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->text('notes')->nullable();

            // Request management
            $table->enum('status', [
                'pending',
                'reviewing',
                'quoted',
                'confirmed',
                'rejected',
                'cancelled',
            ])->default('pending');

            // Quotation
            $table->decimal('quotation_amount', 15, 2)->nullable();
            $table->string('quotation_currency', 10)->default('ZMW');
            $table->date('quotation_valid_until')->nullable();
            $table->text('quotation_notes')->nullable();
            $table->timestamp('quoted_at')->nullable();

            // Administration
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('charter_type');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charter_requests');
    }
};
