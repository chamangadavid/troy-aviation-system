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
        Schema::create('aircrafts', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | GENERAL AIRCRAFT INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('registration')->unique();
            $table->string('aircraft_name')->nullable();

            $table->string('manufacturer');
            $table->string('model');

            $table->string('serial_number')->nullable()->unique();

            $table->string('aircraft_category')->default('passenger');
            // passenger, cargo, private, charter, utility, helicopter, other

            $table->string('aircraft_type')->nullable();
            // Example: Turboprop, Jet, Piston, Helicopter

            $table->unsignedSmallInteger('year_manufactured')->nullable();

            /*
            |--------------------------------------------------------------------------
            | AIRCRAFT CAPACITY AND SPECIFICATIONS
            |--------------------------------------------------------------------------
            */

            $table->unsignedSmallInteger('passenger_capacity')->nullable();

            $table->decimal('cargo_payload_kg', 12, 2)->nullable();

            $table->decimal('maximum_takeoff_weight_kg', 12, 2)->nullable();

            $table->unsignedInteger('maximum_range_km')->nullable();

            $table->unsignedInteger('cruising_speed_kmh')->nullable();

            $table->unsignedTinyInteger('engine_count')->nullable();

            $table->string('engine_type')->nullable();

            $table->string('fuel_type')->nullable();

            /*
            |--------------------------------------------------------------------------
            | OWNERSHIP AND OPERATIONS
            |--------------------------------------------------------------------------
            */

            $table->string('ownership_type')->default('owned');
            // owned, leased, managed

            $table->date('acquisition_date')->nullable();

            $table->string('home_base')->nullable();

            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            */

            $table->string('status')->default('active');
            // active, maintenance, grounded, inactive, retired

            /*
            |--------------------------------------------------------------------------
            | AIRCRAFT IMAGE AND REMARKS
            |--------------------------------------------------------------------------
            */

            $table->string('image_path')->nullable();

            $table->text('remarks')->nullable();

            /*
            |--------------------------------------------------------------------------
            | SYSTEM FIELDS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            $table->index('aircraft_category');
            $table->index('status');
            $table->index('manufacturer');
            $table->index('model');
            $table->index('ownership_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircrafts');
    }
};
