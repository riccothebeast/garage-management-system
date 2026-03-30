<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('plate_number')->unique();
            $table->string('make');          // e.g. Toyota, Nissan
            $table->string('model');         // e.g. Hilux, Premio
            $table->enum('category', ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer']);
            $table->string('chassis_number')->nullable()->unique();
            $table->string('color')->nullable();
            $table->year('year_of_manufacture')->nullable();
            $table->unsignedInteger('current_mileage')->default(0)->comment('Odometer reading in KMs');
            $table->unsignedInteger('next_service_mileage')->nullable();
            $table->date('next_service_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
