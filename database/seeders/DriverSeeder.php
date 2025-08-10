<?php

namespace Database\Seeders;

use App\Enums\DriverStatus;
use App\Enums\LoginType;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = User::where('login_type', LoginType::DRIVER->value)->cursor();

        foreach ($drivers as $driver) {
            Driver::create([
                'user_id' => $driver->id,
                'license_number' => fake()->unique()->regexify('DL-[0-9]{6}'),
                'license_expiry' => now()->addYears(5),
                'status' => DriverStatus::ACTIVE,
                'rating' => fake()->randomFloat(2, 3.5, 5.0), // 3.5 to 5.0
                'total_trips' => fake()->numberBetween(10, 500),
                'total_earnings' => fake()->randomFloat(2, 1000, 50000), // $10.00 to $500.00
                'current_location' => [
                    'lat' => fake()->latitude(),
                    'lng' => fake()->longitude(),
                ],
                'is_online' => fake()->boolean(),
                'last_online_at' => fake()->dateTimeBetween('-1 year', 'now'),
            ]);
        }
    }
}
