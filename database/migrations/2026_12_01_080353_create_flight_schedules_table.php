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
        Schema::create('flight_schedules', function (Blueprint $table) {
            $table->id();

            // Unique public-facing schedule reference
            $table->string('schedule_code')->unique();

            // recurring or dated
            $table->string('schedule_type')->default('dated')->index();

            // Flight information
            $table->string('flight_number')->index();
            $table->string('aircraft_type')->nullable();

            // Route information
            $table->string('departure_airport');
            $table->string('departure_airport_code', 10)->nullable();
            $table->string('destination_airport');
            $table->string('destination_airport_code', 10)->nullable();

            // Times use 24-hour HH:MM format
            $table->time('departure_time');
            $table->time('arrival_time');
            $table->unsignedTinyInteger('arrival_day_offset')->default(0);

            $table->string('timezone')->default('Africa/Lusaka');

            // Recurring schedule information
            $table->json('days_of_week')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            // Individual dated flight information
            $table->date('flight_date')->nullable();

            // Additional information
            $table->unsignedInteger('flight_duration_minutes')->nullable();
            $table->unsignedInteger('total_seats')->nullable();
            $table->text('description')->nullable();

            // draft, published, inactive, cancelled
            $table->string('status')->default('draft')->index();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index([
                'schedule_type',
                'status',
                'flight_date',
            ]);

            $table->index(
                ['departure_airport_code', 'destination_airport_code'],
                'flight_route_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_schedules');
    }
};
