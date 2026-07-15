<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('facility_id')
                  ->constrained('facilities')
                  ->cascadeOnDelete();

            $table->string('name');           // e.g. "Eye", "ENT", "Dental", "Pediatrics"
            $table->string('icon')->nullable(); // optional icon key for the UI

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};