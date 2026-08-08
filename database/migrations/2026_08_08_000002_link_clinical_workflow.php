<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->text('clinical_summary')->nullable()->after('notes');
            $table->text('diagnosis')->nullable()->after('clinical_summary');
            $table->text('treatment_plan')->nullable()->after('diagnosis');
        });

        Schema::table('lab_bookings', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->after('patient_id')->constrained()->nullOnDelete();
            $table->foreignId('ordered_by_doctor_id')->nullable()->after('appointment_id')->constrained('doctors')->nullOnDelete();
            $table->text('result_summary')->nullable()->after('result_file_path');
            $table->timestamp('resulted_at')->nullable()->after('result_summary');
        });

        Schema::table('home_service_requests', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->after('patient_id')->constrained()->nullOnDelete();
        });

        Schema::table('medicine_requests', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->after('patient_id')->constrained()->nullOnDelete();
            $table->foreignId('prescription_id')->nullable()->after('appointment_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('medicine_requests', fn (Blueprint $table) => $table->dropConstrainedForeignId('prescription_id'));
        Schema::table('medicine_requests', fn (Blueprint $table) => $table->dropConstrainedForeignId('appointment_id'));
        Schema::table('home_service_requests', fn (Blueprint $table) => $table->dropConstrainedForeignId('appointment_id'));
        Schema::table('lab_bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ordered_by_doctor_id');
            $table->dropConstrainedForeignId('appointment_id');
            $table->dropColumn(['result_summary', 'resulted_at']);
        });
        Schema::table('appointments', fn (Blueprint $table) => $table->dropColumn(['clinical_summary', 'diagnosis', 'treatment_plan']));
    }
};
