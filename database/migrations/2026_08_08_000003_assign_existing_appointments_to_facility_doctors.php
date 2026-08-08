<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('appointments')->whereNull('doctor_id')->orderBy('id')->each(function ($appointment) {
            $doctor = DB::table('doctors')->where('facility_id', $appointment->facility_id)->where('is_verified', true)->orderBy('id')->first();
            if ($doctor) {
                DB::table('appointments')->where('id', $appointment->id)->update(['doctor_id' => $doctor->id, 'provider_id' => $doctor->user_id]);
            }
        });
    }

    public function down(): void {}
};
