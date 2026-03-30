<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceType;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceTypes = [
            [
                'name' => 'Regular Service',
                'description' => 'Standard vehicle maintenance including oil change, filter replacement, and fluid checks',
                'labour_cost' => 5000.00,
                'estimated_duration_minutes' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Full Service',
                'description' => 'Comprehensive service including regular service plus spark plugs, air filter, and battery check',
                'labour_cost' => 10000.00,
                'estimated_duration_minutes' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Oil Change',
                'description' => 'Oil and oil filter replacement',
                'labour_cost' => 2000.00,
                'estimated_duration_minutes' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Electrical Repair',
                'description' => 'Diagnosis and repair of electrical system faults',
                'labour_cost' => 8000.00,
                'estimated_duration_minutes' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Body Work',
                'description' => 'Dent removal, panel replacement, and paint work',
                'labour_cost' => 15000.00,
                'estimated_duration_minutes' => 240,
                'is_active' => true,
            ],
            [
                'name' => 'Engine Repair',
                'description' => 'Major engine repairs and overhaul',
                'labour_cost' => 20000.00,
                'estimated_duration_minutes' => 300,
                'is_active' => true,
            ],
            [
                'name' => 'Brake Service',
                'description' => 'Brake pad replacement, disc machining, and fluid flush',
                'labour_cost' => 6000.00,
                'estimated_duration_minutes' => 75,
                'is_active' => true,
            ],
            [
                'name' => 'Transmission Repair',
                'description' => 'Transmission fluid change, filter replacement, or major repair',
                'labour_cost' => 18000.00,
                'estimated_duration_minutes' => 180,
                'is_active' => true,
            ],
        ];

        foreach ($serviceTypes as $type) {
            ServiceType::create($type);
        }
    }
}
