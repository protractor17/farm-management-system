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
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->decimal('area', 10, 2); // in hectares
            $table->string('soil_type')->nullable();
            $table->decimal('soil_ph', 4, 2)->nullable();
            $table->text('soil_notes')->nullable();
            $table->decimal('elevation', 8, 2)->nullable(); // meters above sea level
            $table->string('irrigation_type')->nullable();
            $table->enum('status', ['available', 'planted', 'fallow', 'maintenance'])->default('available');
            $table->json('gps_coordinates')->nullable(); // store polygon coordinates
            $table->timestamps();
            
            $table->index(['farm_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
