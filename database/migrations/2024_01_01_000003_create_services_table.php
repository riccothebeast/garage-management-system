<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('garage_entry_no')->unique()->comment('Auto-generated entry number e.g. AGMS-2024-0001');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->enum('service_type', ['Regular', 'Full']);
            $table->string('driver_name');
            $table->string('driver_phone');
            $table->string('driver_email')->nullable();
            $table->unsignedInteger('mileage_at_service')->comment('Odometer reading at time of service');
            $table->unsignedInteger('next_service_mileage')->nullable()->comment('Mileage for next service');
            $table->date('next_service_date')->nullable();
            $table->enum('status', ['Open', 'In Progress', 'Completed', 'Closed'])->default('Open');
            $table->text('notes')->nullable();
            $table->decimal('labour_cost', 10, 2)->default(0.00);
            $table->decimal('parts_cost', 10, 2)->default(0.00);
            $table->decimal('total_cost', 10, 2)->default(0.00);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
