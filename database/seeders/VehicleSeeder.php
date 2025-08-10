<?php

namespace Database\Seeders;

use App\Enums\VehicleType;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = Driver::all();
        $vehicleData = [
            [
                'make' => 'Toyota',
                'model' => 'Camry',
                'year' => '2020',
                'color' => 'Silver',
                'vehicle_type' => VehicleType::SEDAN,
                'capacity' => 4,
            ],
            [
                'make' => 'Honda',
                'model' => 'CR-V',
                'year' => '2021',
                'color' => 'Black',
                'vehicle_type' => VehicleType::SUV,
                'capacity' => 5,
            ],
            [
                'make' => 'BMW',
                'model' => '3 Series',
                'year' => '2022',
                'color' => 'White',
                'vehicle_type' => VehicleType::LUXURY,
                'capacity' => 4,
            ],
        ];

        foreach ($drivers as $index => $driver) {
            $vehicleInfo = $vehicleData[$index % count($vehicleData)];
            
            Vehicle::create([
                'driver_id' => $driver->id,
                'make' => $vehicleInfo['make'],
                'model' => $vehicleInfo['model'],
                'year' => $vehicleInfo['year'],
                'color' => $vehicleInfo['color'],
                'license_plate' => fake()->unique()->regexify('[A-Z]{3}[0-9]{3}'),
                'vin' => fake()->unique()->regexify('[A-Z0-9]{17}'),
                'vehicle_type' => $vehicleInfo['vehicle_type'],
                'capacity' => $vehicleInfo['capacity'],
                'is_active' => true,
                'registration_expiry' => now()->addYears(2),
                'insurance_expiry' => now()->addYears(1),
            ]);
        }
    }
}
