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
        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "Regular Service", "Full Service", "Oil Change"
            $table->text('description')->nullable();
            $table->decimal('labour_cost', 10, 2); // Fixed labour cost for this service type
            $table->boolean('is_active')->default(true);
            $table->integer('estimated_duration_minutes')->nullable(); // Estimated time to complete
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_types');
    }
};
