<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('facility_id')
                  ->constrained('facilities')
                  ->cascadeOnDelete();

            // Optional — some services belong to a specific department (e.g. "Eye test" -> Eye dept)
            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->string('name');                    // e.g. "Full blood count", "Root canal"
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('duration_minutes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_services');
    }
};