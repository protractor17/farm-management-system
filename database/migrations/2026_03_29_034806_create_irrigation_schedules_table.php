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
        Schema::create('irrigation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->date('schedule_date');
            $table->enum('type', ['drip', 'sprinkler', 'flood', 'manual']);
            $table->decimal('duration_hours', 5, 2);
            $table->decimal('water_usage', 10, 2)->nullable(); // in cubic meters
            $table->boolean('is_automated')->default(false);
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'skipped'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['field_id', 'schedule_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('irrigation_schedules');
    }
};
