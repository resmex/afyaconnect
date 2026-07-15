<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->unique();            // RX-YYYYMMDD-NNNN
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pharmacy_id')->nullable()->constrained('pharmacies')->nullOnDelete();
            // External (Overpass/map-only) pharmacy — filled when pharmacy_id is null
            $table->string('external_provider_name')->nullable();
            $table->string('external_provider_type')->nullable()->default('pharmacy');
            $table->decimal('external_latitude', 10, 7)->nullable();
            $table->decimal('external_longitude', 10, 7)->nullable();
            $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $table->string('medicine_name');                              // free-text or from medicine record
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('delivery_latitude', 10, 7)->nullable();
            $table->decimal('delivery_longitude', 10, 7)->nullable();
            $table->string('delivery_address')->nullable();
            $table->string('prescription_path')->nullable();             // uploaded file
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'processing',
                'ready_for_pickup',
                'out_for_delivery',
                'completed',
                'cancelled',
            ])->default('pending');
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_requests');
    }
};
