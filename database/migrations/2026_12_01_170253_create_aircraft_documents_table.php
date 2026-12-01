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
        Schema::create('aircraft_documents', function (Blueprint $table) {
            $table->id();

            // Aircraft relationship
            $table->foreignId('aircraft_id')
                ->constrained('aircrafts')
                ->cascadeOnDelete();

            // Document information
            $table->string('title');
            $table->string('document_type');
            $table->string('document_number')->nullable();

            // Issuing authority
            $table->string('issuing_authority')->nullable();

            // Document dates
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();

            // Stored file information
            $table->string('file_path');
            $table->string('original_file_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);

            // Additional information
            $table->text('description')->nullable();

            // User who uploaded the document
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['aircraft_id', 'document_type']);
            $table->index('expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_documents');
    }
};
