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
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('quotation_amount', 14, 2)->nullable();
            $table->string('quotation_currency', 3)->default('ZMW');
            $table->date('quotation_valid_until')->nullable();
            $table->text('quotation_notes')->nullable();
            $table->timestamp('quoted_at')->nullable();

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
             $table->dropForeign(['processed_by']);

            $table->dropColumn([
                'quotation_amount',
                'quotation_currency',
                'quotation_valid_until',
                'quotation_notes',
                'quoted_at',
                'processed_by',
            ]);
        });
    }
};
