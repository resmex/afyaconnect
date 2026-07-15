<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('doctor_id')
                  ->nullable()
                  ->constrained('doctors')
                  ->nullOnDelete();

            $table->foreignId('patient_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained('appointments')
                  ->nullOnDelete();

            $table->string('medicine');
            $table->string('dosage')->nullable();
            $table->string('duration')->nullable();
            $table->text('instructions')->nullable();

            $table->string('ref')->unique();

            $table->enum('status', [
                'active',
                'dispensed',
                'cancelled',
            ])->default('active');

            $table->timestamp('signed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};