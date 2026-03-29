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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->enum('role', ['admin', 'farm_manager', 'worker', 'viewer'])->default('worker')->after('address');
            $table->boolean('is_active')->default(true)->after('role');
            $table->date('hire_date')->nullable()->after('is_active');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('hire_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_farm_fields_to_users');
    }
};
