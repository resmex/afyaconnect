<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('provider_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('provider_role')->nullable(); // nurse, doctor, therapist, etc.
            $table->enum('service_type', [
                'nurse',
                'doctor',
                'therapist',
                'physiotherapist',
                'lab_sample_collection',
                'medicine_delivery',
                'emergency_support',
            ]);
            $table->enum('request_for', ['self', 'other'])->default('self');
            $table->string('client_name'); // who receives the service
            $table->string('client_phone')->nullable();
            $table->string('relationship')->nullable(); // if for other
            $table->decimal('service_latitude', 10, 7)->nullable();
            $table->decimal('service_longitude', 10, 7)->nullable();
            $table->string('service_address')->nullable();
            $table->date('preferred_date')->nullable();
            $table->time('preferred_time')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'on_the_way',
                'arrived',
                'completed',
                'cancelled',
            ])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
