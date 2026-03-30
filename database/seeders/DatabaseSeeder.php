<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\ServiceChecklist;
use App\Models\Part;
use App\Models\Repair;
use App\Models\Payment;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -------------------------------------------------------
        // 1. USERS
        // -------------------------------------------------------
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@agms.co.ke',
            'password' => Hash::make('password'),
        ]);

        $tech = User::create([
            'name'     => 'John Mechanic',
            'email'    => 'john@agms.co.ke',
            'password' => Hash::make('password'),
        ]);

        // -------------------------------------------------------
        // 2. CUSTOMERS
        // -------------------------------------------------------
        $customers = [
            ['name' => 'James Kamau',    'phone' => '0712345678', 'email' => 'jkamau@gmail.com',    'address' => 'Westlands, Nairobi'],
            ['name' => 'Mary Wanjiru',   'phone' => '0723456789', 'email' => 'mwanjiru@gmail.com',   'address' => 'Langata, Nairobi'],
            ['name' => 'Peter Omondi',   'phone' => '0734567890', 'email' => 'pomondi@gmail.com',    'address' => 'Kisumu'],
            ['name' => 'Grace Achieng',  'phone' => '0745678901', 'email' => 'gachieng@gmail.com',   'address' => 'Mombasa'],
            ['name' => 'David Mwangi',   'phone' => '0756789012', 'email' => 'dmwangi@gmail.com',    'address' => 'Thika'],
        ];

        $createdCustomers = collect($customers)->map(fn($c) => Customer::create($c));

        // -------------------------------------------------------
        // 3. VEHICLES
        // -------------------------------------------------------
        $vehicles = [
            ['customer_id' => $createdCustomers[0]->id, 'plate_number' => 'KDA 123A', 'make' => 'Toyota',  'model' => 'Hilux',    'category' => 'Truck',    'chassis_number' => 'TN12345678', 'color' => 'White',  'year_of_manufacture' => 2019, 'current_mileage' => 45000],
            ['customer_id' => $createdCustomers[1]->id, 'plate_number' => 'KCB 456B', 'make' => 'Nissan',  'model' => 'X-Trail',  'category' => 'Car',      'chassis_number' => 'NS23456789', 'color' => 'Silver', 'year_of_manufacture' => 2020, 'current_mileage' => 30000],
            ['customer_id' => $createdCustomers[2]->id, 'plate_number' => 'KBZ 789C', 'make' => 'Toyota',  'model' => 'Premio',   'category' => 'Car',      'chassis_number' => 'TP34567890', 'color' => 'Black',  'year_of_manufacture' => 2018, 'current_mileage' => 78000],
            ['customer_id' => $createdCustomers[3]->id, 'plate_number' => 'KDF 321D', 'make' => 'Isuzu',   'model' => 'NKR',      'category' => 'Mini Truck','chassis_number' => 'IZ45678901', 'color' => 'Blue',   'year_of_manufacture' => 2017, 'current_mileage' => 95000],
            ['customer_id' => $createdCustomers[4]->id, 'plate_number' => 'KCA 654E', 'make' => 'Subaru',  'model' => 'Forester', 'category' => 'Car',      'chassis_number' => 'SB56789012', 'color' => 'Red',    'year_of_manufacture' => 2021, 'current_mileage' => 15000],
        ];

        $createdVehicles = collect($vehicles)->map(fn($v) => Vehicle::create($v));

        // -------------------------------------------------------
        // 4. SERVICES
        // -------------------------------------------------------
        $serviceData = [
            // Completed regular service for Vehicle 1
            [
                'vehicle'      => $createdVehicles[0],
                'service_type' => 'Regular',
                'driver_name'  => 'James Kamau',
                'driver_phone' => '0712345678',
                'mileage'      => 40000,
                'labour_cost'  => 1500,
                'status'       => 'Closed',
                'created_at'   => Carbon::now()->subDays(95),
            ],
            // Completed full service for Vehicle 2
            [
                'vehicle'      => $createdVehicles[1],
                'service_type' => 'Full',
                'driver_name'  => 'Mary Wanjiru',
                'driver_phone' => '0723456789',
                'mileage'      => 28000,
                'labour_cost'  => 4500,
                'status'       => 'Closed',
                'created_at'   => Carbon::now()->subDays(60),
            ],
            // In Progress service for Vehicle 3
            [
                'vehicle'      => $createdVehicles[2],
                'service_type' => 'Regular',
                'driver_name'  => 'Peter Omondi',
                'driver_phone' => '0734567890',
                'mileage'      => 78000,
                'labour_cost'  => 2000,
                'status'       => 'In Progress',
                'created_at'   => Carbon::now()->subDays(1),
            ],
            // New open service for Vehicle 4
            [
                'vehicle'      => $createdVehicles[3],
                'service_type' => 'Full',
                'driver_name'  => 'Grace Achieng',
                'driver_phone' => '0745678901',
                'mileage'      => 95000,
                'labour_cost'  => 5000,
                'status'       => 'Open',
                'created_at'   => Carbon::now(),
            ],
        ];

        foreach ($serviceData as $i => $sd) {
            $vehicle = $sd['vehicle'];
            $service = Service::create([
                'garage_entry_no'     => 'AGMS-2024-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'vehicle_id'          => $vehicle->id,
                'customer_id'         => $vehicle->customer_id,
                'service_type'        => $sd['service_type'],
                'driver_name'         => $sd['driver_name'],
                'driver_phone'        => $sd['driver_phone'],
                'mileage_at_service'  => $sd['mileage'],
                'next_service_mileage'=> $sd['mileage'] + ($sd['service_type'] === 'Full' ? 10000 : 5000),
                'next_service_date'   => Carbon::parse($sd['created_at'])->addDays($sd['service_type'] === 'Full' ? 180 : 90),
                'status'              => $sd['status'],
                'labour_cost'         => $sd['labour_cost'],
                'parts_cost'          => 0,
                'total_cost'          => $sd['labour_cost'],
                'created_by'          => $tech->id,
                'created_at'          => $sd['created_at'],
            ]);

            // Create checklist
            $checklistData = ['service_id' => $service->id];
            if ($sd['status'] !== 'Open') {
                $checklistData = array_merge($checklistData, [
                    'oil_and_filter'    => true,  'oil_and_filter_note'    => 'Changed 5W-30',
                    'all_fluids'        => true,  'all_fluids_note'        => 'All topped up',
                    'tires'             => true,  'tires_note'             => 'Pressure set to 32 PSI',
                    'belts_and_hoses'   => true,  'belts_and_hoses_note'   => 'OK',
                    'lubricate_chassis' => true,
                ]);
                if ($sd['service_type'] === 'Full') {
                    $checklistData = array_merge($checklistData, [
                        'brakes_and_wheel_bearings' => true,
                        'spark_plugs'               => true,  'spark_plugs_note' => 'Replaced all 4',
                        'air_filter'                => true,  'air_filter_note'  => 'New filter installed',
                        'battery'                   => true,  'battery_note'     => '12.6V - Good',
                        'brake_fluid'               => true,
                        'lights'                    => true,
                        'exhaust'                   => true,  'exhaust_note'     => 'No leaks',
                        'shock_absorbers'           => true,  'shock_absorbers_note' => 'Slight wear - monitor',
                        'transmission_fluid'        => true,
                    ]);
                }
            }
            ServiceChecklist::create($checklistData);

            // Add parts for completed services
            if ($sd['status'] !== 'Open') {
                $parts = [
                    ['part_name' => 'Engine Oil (5W-30)', 'quantity' => 4, 'unit_price' => 850],
                    ['part_name' => 'Oil Filter',         'quantity' => 1, 'unit_price' => 450],
                ];
                if ($sd['service_type'] === 'Full') {
                    $parts[] = ['part_name' => 'Air Filter',     'quantity' => 1, 'unit_price' => 1200];
                    $parts[] = ['part_name' => 'Spark Plugs x4', 'quantity' => 1, 'unit_price' => 2400];
                }
                foreach ($parts as $p) {
                    Part::create(array_merge($p, ['service_id' => $service->id]));
                }

                // Add repair for vehicle 2
                if ($i === 1) {
                    Repair::create([
                        'service_id'    => $service->id,
                        'diagnosis'     => 'Brake pads worn beyond minimum thickness',
                        'repair_action' => 'Replaced front brake pads and resurfaced rotors',
                        'repair_cost'   => 3500,
                        'status'        => 'Completed',
                    ]);
                }

                $service->recalculateTotalCost();

                // Add payment
                Payment::create([
                    'service_id'     => $service->id,
                    'amount_paid'    => $service->fresh()->total_cost,
                    'payment_method' => $i === 1 ? 'M-Pesa' : 'Cash',
                    'mpesa_transaction_code' => $i === 1 ? 'QGH7XK12AB' : null,
                    'mpesa_phone'    => $i === 1 ? '0723456789' : null,
                    'payment_status' => 'Paid',
                    'received_by'    => $admin->id,
                    'paid_at'        => $sd['created_at'],
                ]);
            }
        }

        $this->command->info('✅ AGMS Sample data seeded successfully!');
        $this->command->info('   Admin login: admin@agms.co.ke / password');
        $this->command->info('   Tech login:  john@agms.co.ke  / password');
    }
}
