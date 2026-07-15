<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_service_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Filled in once a nurse/doctor accepts the request — null while pending
            $table->foreignId('provider_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->enum('service_type', ['nurse', 'doctor', 'lab_collection']);

            // The specific task, e.g. "Wound dressing", "Elderly care", "Blood pressure check"
            $table->string('task');

            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->dateTime('scheduled_at')->nullable();

            $table->enum('status', [
                'pending',
                'accepted',
                'on_the_way',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->decimal('price', 10, 2)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_service_requests');
    }
};