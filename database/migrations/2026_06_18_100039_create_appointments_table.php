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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Patient who booked
            $table->foreignId('patient_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Hospital / clinic
            $table->foreignId('facility_id')
                  ->nullable()
                  ->constrained('facilities')
                  ->nullOnDelete();

            // Service requested (e.g. Eye Test, Consultation)
            $table->foreignId('service_id')
                  ->nullable()
                  ->constrained('facility_services')
                  ->nullOnDelete();

            // Provider user (doctor/nurse)
            $table->foreignId('provider_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Date and time
            $table->dateTime('scheduled_at')->nullable();

            // Appointment status
            $table->enum('status', [
                'pending',
                'confirmed',
                'completed',
                'cancelled'
            ])->default('pending');

            // Symptoms or additional notes
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};