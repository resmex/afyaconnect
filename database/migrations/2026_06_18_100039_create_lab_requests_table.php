<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The laboratory facility handling this test (nullable until assigned)
            $table->foreignId('facility_id')
                  ->nullable()
                  ->constrained('facilities')
                  ->nullOnDelete();

            $table->string('test_type'); // e.g. "Full blood count", "Malaria test", "COVID test"

            $table->enum('mode', ['visit', 'home_collection'])->default('visit');
            $table->string('address')->nullable(); // only used when mode = home_collection

            $table->enum('status', [
                'pending',
                'sample_collected',
                'processing',
                'ready',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->string('result_file_path')->nullable(); // PDF uploaded by the lab
            $table->text('result_notes')->nullable();

            $table->decimal('price', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_requests');
    }
};