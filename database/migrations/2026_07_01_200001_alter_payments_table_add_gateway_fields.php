<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('currency', 3)->default('TZS')->after('amount');
            $table->string('provider_reference')->nullable()->after('reference');
            $table->string('trx_id')->nullable()->unique()->after('provider_reference');
            $table->text('payment_url')->nullable()->after('trx_id');
            $table->json('raw_response')->nullable()->after('payment_url');
        });

        // Extend status enum to include 'cancelled'
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending','paid','failed','cancelled','refunded') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['currency', 'provider_reference', 'trx_id', 'payment_url', 'raw_response']);
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending'");
        }
    }
};
