<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provider_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('users')->cascadeOnDelete();
            $table->string('provider_role'); // nurse, doctor, therapist, etc.
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('method')->nullable(); // M-Pesa, Bank, etc.
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->date('payout_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_payouts');
    }
};
