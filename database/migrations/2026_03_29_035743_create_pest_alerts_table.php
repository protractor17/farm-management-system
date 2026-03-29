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
        Schema::create('pest_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->foreignId('field_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('planting_record_id')->nullable()->constrained()->onDelete('set null');
            $table->string('pest_disease_name');
            $table->enum('type', ['pest', 'disease']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->date('detection_date');
            $table->text('description');
            $table->text('treatment_applied')->nullable();
            $table->date('treatment_date')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->date('resolution_date')->nullable();
            $table->json('images')->nullable();
            $table->timestamps();
            
            $table->index(['farm_id', 'type', 'severity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pest_alerts');
    }
};
