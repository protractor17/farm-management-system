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
        Schema::create('planting_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('crop_id')->constrained()->onDelete('cascade');
            $table->foreignId('planted_by')->constrained('users')->onDelete('cascade');
            $table->date('planting_date');
            $table->decimal('seeds_used', 10, 2)->nullable(); // in kg or units
            $table->decimal('seed_cost', 12, 2)->nullable();
            $table->decimal('planting_density', 10, 2)->nullable(); // plants per hectare
            $table->integer('expected_harvest_days')->nullable();
            $table->date('expected_harvest_date')->nullable();
            $table->text('notes')->nullable();
            $table->enum('stage', ['germination', 'vegetative', 'flowering', 'fruiting', 'mature', 'harvested'])->default('germination');
            $table->timestamps();
            
            $table->index(['field_id', 'crop_id', 'stage']);
            $table->index('expected_harvest_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planting_records');
    }
};
