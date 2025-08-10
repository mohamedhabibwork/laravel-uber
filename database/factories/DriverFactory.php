<?php

namespace Database\Factories;

use App\Enums\DriverStatus;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'license_number' => fake()->unique()->regexify('DL-[0-9]{6}'),
            'license_expiry' => fake()->dateTimeBetween('now', '+5 years'),
            'status' => DriverStatus::ACTIVE,
            'rating' => fake()->randomFloat(2, 3.5, 5.0),
            'total_trips' => fake()->numberBetween(10, 500),
            'total_earnings' => fake()->randomFloat(2, 1000, 50000),
            'current_location' => [
                'lat' => fake()->latitude(),
                'lng' => fake()->longitude(),
            ],
            'is_online' => fake()->boolean(),
            'last_online_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure()
    {
        return $this->afterCreating(function (Driver $driver) {
            // Create wallet for driver if it doesn't exist
            if (!$driver->wallet) {
                $driver->wallet()->create([
                    'currency' => 'USD',
                    'balance' => fake()->randomFloat(2, 0, 5000),
                ]);
            }
        });
    }
}
