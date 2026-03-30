<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceChecklist extends Model
{
    use HasFactory;

    protected $table = 'service_checklists';

    protected $fillable = [
        'service_id',
        // Regular & Full
        'oil_and_filter',        'oil_and_filter_note',
        'all_fluids',            'all_fluids_note',
        'tires',                 'tires_note',
        'belts_and_hoses',       'belts_and_hoses_note',
        'lubricate_chassis',     'lubricate_chassis_note',
        // Full service only
        'brakes_and_wheel_bearings', 'brakes_and_wheel_bearings_note',
        'engine_thermostat',     'engine_thermostat_note',
        'spark_plugs',           'spark_plugs_note',
        'cooling_system',        'cooling_system_note',
        'leaks_check',           'leaks_check_note',
        'air_filter',            'air_filter_note',
        'battery',               'battery_note',
        'brake_fluid',           'brake_fluid_note',
        'washer_fluid',          'washer_fluid_note',
        'wiper_blades',          'wiper_blades_note',
        'lights',                'lights_note',
        'exhaust',               'exhaust_note',
        'shock_absorbers',       'shock_absorbers_note',
        'transmission_fluid',    'transmission_fluid_note',
        'general_notes',
    ];

    protected $casts = [
        'oil_and_filter'             => 'boolean',
        'all_fluids'                 => 'boolean',
        'tires'                      => 'boolean',
        'belts_and_hoses'            => 'boolean',
        'lubricate_chassis'          => 'boolean',
        'brakes_and_wheel_bearings'  => 'boolean',
        'engine_thermostat'          => 'boolean',
        'spark_plugs'                => 'boolean',
        'cooling_system'             => 'boolean',
        'leaks_check'                => 'boolean',
        'air_filter'                 => 'boolean',
        'battery'                    => 'boolean',
        'brake_fluid'                => 'boolean',
        'washer_fluid'               => 'boolean',
        'wiper_blades'               => 'boolean',
        'lights'                     => 'boolean',
        'exhaust'                    => 'boolean',
        'shock_absorbers'            => 'boolean',
        'transmission_fluid'         => 'boolean',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Checklist belongs to one service */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Items applicable to Regular service */
    public static function regularItems(): array
    {
        return [
            'oil_and_filter'    => 'Change Oil & Filter',
            'all_fluids'        => 'Check All Fluids',
            'tires'             => 'Check Tires (Pressure & Condition)',
            'belts_and_hoses'   => 'Check All Belts & Hoses',
            'lubricate_chassis' => 'Lubricate Chassis',
        ];
    }

    /** Items applicable to Full service (includes all regular + extra) */
    public static function fullItems(): array
    {
        return array_merge(self::regularItems(), [
            'brakes_and_wheel_bearings' => 'Check Brakes & Wheel Bearings',
            'engine_thermostat'         => 'Check Engine Thermostat Temperature',
            'spark_plugs'               => 'Replace Spark Plugs',
            'cooling_system'            => 'Inspect Cooling System Hoses & Fluid',
            'leaks_check'               => 'Check for Leaks or Other Problems',
            'air_filter'                => 'Change Air Filter',
            'battery'                   => 'Check Battery',
            'brake_fluid'               => 'Check Brake Fluid',
            'washer_fluid'              => 'Check Washer Fluid',
            'wiper_blades'              => 'Check Wiper Blades',
            'lights'                    => 'Check Lights',
            'exhaust'                   => 'Check Exhaust',
            'shock_absorbers'           => 'Check Shock Absorbers',
            'transmission_fluid'        => 'Check Transmission Fluid',
        ]);
    }

    /** Returns checklist items for this service's type */
    public function applicableItems(): array
    {
        return $this->service->service_type === 'Full'
            ? self::fullItems()
            : self::regularItems();
    }

    /** How many items are completed out of applicable ones */
    public function completionStats(): array
    {
        $items     = array_keys($this->applicableItems());
        $total     = count($items);
        $completed = collect($items)->filter(fn($item) => $this->$item)->count();
        return ['completed' => $completed, 'total' => $total];
    }
}
