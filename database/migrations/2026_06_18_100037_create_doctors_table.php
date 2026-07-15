<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            // Every doctor profile belongs to exactly one user account (role = 'doctor')
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            // A doctor can be attached to a facility, or work independently (telemedicine only)
            $table->foreignId('facility_id')
                  ->nullable()
                  ->constrained('facilities')
                  ->nullOnDelete();

            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->string('specialty');             // e.g. "Ophthalmologist", "Cardiologist"
            $table->text('bio')->nullable();
            $table->unsignedInteger('years_experience')->nullable();
            $table->decimal('consultation_fee', 10, 2)->default(0);

            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};