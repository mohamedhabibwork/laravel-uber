<?php

namespace Database\Seeders;

use App\Enums\DriverApplicationStatus;
use App\Enums\LoginType;
use App\Models\DriverApplication;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get passengers who don't have driver profiles yet
        $passengers = User::where('login_type', LoginType::PASSENGER->value)
            ->whereDoesntHave('driver')
            ->whereDoesntHave('driverApplication')
            ->take(5)
            ->get();

        foreach ($passengers as $passenger) {
            DriverApplication::create([
                'user_id' => $passenger->id,
                'license_number' => fake()->unique()->regexify('DL-[0-9]{6}'),
                'license_expiry' => fake()->dateTimeBetween('now', '+5 years'),
                'vehicle_make' => fake()->randomElement(['Toyota', 'Honda', 'BMW', 'Mercedes', 'Ford']),
                'vehicle_model' => fake()->randomElement(['Camry', 'CR-V', '3 Series', 'C-Class', 'Focus']),
                'vehicle_year' => fake()->numberBetween(2015, 2024),
                'vehicle_color' => fake()->randomElement(['Silver', 'Black', 'White', 'Red', 'Blue']),
                'vehicle_license_plate' => fake()->unique()->regexify('[A-Z]{3}[0-9]{3}'),
                'vehicle_vin' => fake()->unique()->regexify('[A-Z0-9]{17}'),
                'vehicle_type' => fake()->randomElement(['sedan', 'suv', 'luxury']),
                'vehicle_capacity' => fake()->numberBetween(4, 7),
                'status' => fake()->randomElement([
                    DriverApplicationStatus::PENDING,
                    DriverApplicationStatus::APPROVED,
                    DriverApplicationStatus::REJECTED,
                ]),
                'submitted_at' => fake()->dateTimeBetween('-30 days', 'now'),
                'reviewed_at' => fake()->boolean(70) ? fake()->dateTimeBetween('-7 days', 'now') : null,
                'reviewed_by' => fake()->boolean(70) ? User::where('login_type', LoginType::ADMIN->value)->first()?->id : null,
                'rejection_reason' => fake()->boolean(20) ? fake()->sentence() : null,
                'notes' => fake()->boolean(30) ? fake()->paragraph() : null,
            ]);
        }
    }
} 