<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();          // used in the URL e.g. /nearby/aga-khan

            $table->enum('type', [
                'hospital',
                'clinic',
                'dental',
                'eye',
                'laboratory',
                'pharmacy',
                'home_nursing',
            ]);

            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();

            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone')->nullable();

            // Day-by-day opening hours, e.g. {"mon":"08:00-18:00","tue":"08:00-18:00", ...}
            // Whether the facility is "Open now" is worked out in the app from this,
            // rather than stored as a column that could go stale.
            $table->json('opening_hours')->nullable();

            // e.g. ["NHIF","Britam","Jubilee"]
            $table->json('insurance_accepted')->nullable();

            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->string('status')->default('active');   // active | inactive | suspended
            $table->boolean('is_approved')->default(true); // approved for listing

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};