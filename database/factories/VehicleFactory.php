<?php

namespace Database\Factories;

use App\Enums\VehicleType;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicleTypes = [
            VehicleType::SEDAN,
            VehicleType::SUV,
            VehicleType::LUXURY,
            VehicleType::VAN,
        ];

        $vehicleType = fake()->randomElement($vehicleTypes);
        $makes = ['Toyota', 'Honda', 'BMW', 'Mercedes', 'Ford', 'Chevrolet', 'Nissan', 'Hyundai'];
        $models = ['Camry', 'CR-V', '3 Series', 'C-Class', 'Focus', 'Cruze', 'Altima', 'Elantra'];

        return [
            'driver_id' => Driver::factory(),
            'make' => fake()->randomElement($makes),
            'model' => fake()->randomElement($models),
            'year' => fake()->numberBetween(2018, 2024),
            'color' => fake()->colorName(),
            'license_plate' => fake()->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'vin' => fake()->unique()->regexify('[A-Z0-9]{17}'),
            'vehicle_type' => $vehicleType,
            'capacity' => $vehicleType->capacity(),
            'is_active' => true,
            'registration_expiry' => fake()->dateTimeBetween('now', '+2 years'),
            'insurance_expiry' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
