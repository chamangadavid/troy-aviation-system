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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Booking identification
            $table->string('booking_reference')->unique();

            // passenger or cargo
            $table->string('service_type');

            // Domestic or International (passenger flights only)
            $table->string('flight_scope')->nullable();

            // one_way, return, multi_leg (passenger flights only)
            $table->string('trip_type')->nullable();

            // Journey / cargo movement details
            $table->string('departure_location');
            $table->string('destination_location');
            $table->date('departure_date');
            $table->date('return_date')->nullable();

            // Passenger details
            $table->unsignedInteger('passenger_count')->nullable();

            // Cargo details
            $table->text('cargo_description')->nullable();
            $table->decimal('cargo_weight_kg', 12, 2)->nullable();
            $table->string('cargo_dimensions')->nullable();
            $table->unsignedInteger('cargo_package_count')->nullable();

            // Aircraft preference
            $table->string('preferred_aircraft')->nullable();

            // Customer contact details
            $table->string('full_name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone');

            // Additional instructions
            $table->text('notes')->nullable();

            // pending, reviewing, quoted, confirmed, rejected, cancelled
            $table->string('status')->default('pending');

            // Optional link to a registered customer
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['service_type', 'status']);
            $table->index('departure_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
