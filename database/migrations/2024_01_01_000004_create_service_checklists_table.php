<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->unique()->constrained('services')->onDelete('cascade');

            // --- REGULAR & FULL SERVICE ITEMS ---
            $table->boolean('oil_and_filter')->default(false);
            $table->string('oil_and_filter_note')->nullable();

            $table->boolean('all_fluids')->default(false);
            $table->string('all_fluids_note')->nullable();

            $table->boolean('tires')->default(false);
            $table->string('tires_note')->nullable();

            $table->boolean('belts_and_hoses')->default(false);
            $table->string('belts_and_hoses_note')->nullable();

            $table->boolean('lubricate_chassis')->default(false);
            $table->string('lubricate_chassis_note')->nullable();

            // --- FULL SERVICE ONLY ITEMS ---
            $table->boolean('brakes_and_wheel_bearings')->default(false);
            $table->string('brakes_and_wheel_bearings_note')->nullable();

            $table->boolean('engine_thermostat')->default(false);
            $table->string('engine_thermostat_note')->nullable();

            $table->boolean('spark_plugs')->default(false);
            $table->string('spark_plugs_note')->nullable();

            $table->boolean('cooling_system')->default(false);
            $table->string('cooling_system_note')->nullable();

            $table->boolean('leaks_check')->default(false);
            $table->string('leaks_check_note')->nullable();

            $table->boolean('air_filter')->default(false);
            $table->string('air_filter_note')->nullable();

            $table->boolean('battery')->default(false);
            $table->string('battery_note')->nullable();

            $table->boolean('brake_fluid')->default(false);
            $table->string('brake_fluid_note')->nullable();

            $table->boolean('washer_fluid')->default(false);
            $table->string('washer_fluid_note')->nullable();

            $table->boolean('wiper_blades')->default(false);
            $table->string('wiper_blades_note')->nullable();

            $table->boolean('lights')->default(false);
            $table->string('lights_note')->nullable();

            $table->boolean('exhaust')->default(false);
            $table->string('exhaust_note')->nullable();

            $table->boolean('shock_absorbers')->default(false);
            $table->string('shock_absorbers_note')->nullable();

            $table->boolean('transmission_fluid')->default(false);
            $table->string('transmission_fluid_note')->nullable();

            $table->text('general_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_checklists');
    }
};
