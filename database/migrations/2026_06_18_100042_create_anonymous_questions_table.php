<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anonymous_questions', function (Blueprint $table) {
            $table->id();

            // We still store who asked (for the patient's own "my questions" history),
            // but the UI never shows this to other patients or to the replying doctor
            // when is_anonymous is true.
            $table->foreignId('patient_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('category'); // e.g. "Sexual health", "Mental health", "Pregnancy"
            $table->text('question');

            $table->boolean('is_anonymous')->default(true);

            $table->enum('status', ['open', 'answered'])->default('open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anonymous_questions');
    }
};