<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lab_id')->constrained('labs')->cascadeOnDelete();
            $table->foreignId('lab_test_id')->nullable()->constrained('lab_tests')->nullOnDelete();
            $table->string('test_name'); // store name in case test is deleted
            $table->enum('mode', ['visit', 'home_collection'])->default('visit');
            $table->decimal('collection_latitude', 10, 7)->nullable();
            $table->decimal('collection_longitude', 10, 7)->nullable();
            $table->string('collection_address')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'sample_collected',
                'processing',
                'completed',
                'cancelled',
            ])->default('pending');
            $table->string('result_file_path')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_bookings');
    }
};
