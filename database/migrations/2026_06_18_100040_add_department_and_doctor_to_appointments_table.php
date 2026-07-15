<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Which department the appointment is under (e.g. "Eye", "Dental")
            $table->foreignId('department_id')
                  ->nullable()
                  ->after('service_id')
                  ->constrained('departments')
                  ->nullOnDelete();

            // Richer reference to the doctor's professional profile
            // (consultation_fee, specialty, rating) without joining through users.
            // The existing provider_id column still points at users.id and is kept
            // for backward compatibility with the original booking flow.
            $table->foreignId('doctor_id')
                  ->nullable()
                  ->after('provider_id')
                  ->constrained('doctors')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('doctor_id');
        });
    }
};