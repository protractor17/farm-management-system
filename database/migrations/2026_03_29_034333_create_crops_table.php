<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('scientific_name')->nullable();
            $table->string('variety')->nullable();
            $table->text('description')->nullable();
            $table->integer('growing_days_min'); // minimum days to harvest
            $table->integer('growing_days_max'); // maximum days to harvest
            $table->decimal('ideal_temperature_min', 5, 2)->nullable();
            $table->decimal('ideal_temperature_max', 5, 2)->nullable();
            $table->decimal('ideal_rainfall_min', 8, 2)->nullable(); // mm per season
            $table->decimal('ideal_rainfall_max', 8, 2)->nullable();
            $table->string('planting_season')->nullable();
            $table->decimal('expected_yield_per_hectare', 10, 2)->nullable(); // in kg
            $table->json('images')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->unique(['name', 'variety']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
