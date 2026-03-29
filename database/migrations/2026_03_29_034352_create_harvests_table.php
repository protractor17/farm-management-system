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
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_record_id')->constrained()->onDelete('cascade');
            $table->foreignId('harvested_by')->constrained('users')->onDelete('cascade');
            $table->date('harvest_date');
            $table->decimal('quantity_harvested', 12, 2); // in kg
            $table->decimal('waste_quantity', 12, 2)->default(0);
            $table->string('quality_grade')->nullable(); // A, B, C, etc.
            $table->decimal('unit_price', 12, 2)->nullable(); // price per kg
            $table->decimal('total_value', 14, 2)->nullable();
            $table->text('notes')->nullable();
            $table->json('images')->nullable();
            $table->timestamps();
            
            $table->index('harvest_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};
