<?php

namespace Database\Factories;

use App\Enums\DriverApplicationStatus;
use App\Enums\VehicleType;
use App\Models\DriverApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DriverApplication>
 */
class DriverApplicationFactory extends Factory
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
            'vehicle_make' => fake()->randomElement(['Toyota', 'Honda', 'BMW', 'Mercedes', 'Ford', 'Chevrolet']),
            'vehicle_model' => fake()->randomElement(['Camry', 'CR-V', '3 Series', 'C-Class', 'Focus', 'Malibu']),
            'vehicle_year' => fake()->numberBetween(2015, 2024),
            'vehicle_color' => fake()->randomElement(['Silver', 'Black', 'White', 'Red', 'Blue', 'Gray']),
            'vehicle_license_plate' => fake()->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'vehicle_vin' => fake()->unique()->regexify('[A-Z0-9]{17}'),
            'vehicle_type' => fake()->randomElement([VehicleType::SEDAN, VehicleType::SUV, VehicleType::LUXURY]),
            'vehicle_capacity' => fake()->numberBetween(4, 7),
            'status' => DriverApplicationStatus::PENDING,
            'submitted_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'reviewed_at' => null,
            'reviewed_by' => null,
            'rejection_reason' => null,
            'notes' => null,
        ];
    }

    /**
     * Indicate that the application is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DriverApplicationStatus::APPROVED,
            'reviewed_at' => fake()->dateTimeBetween('-7 days', 'now'),
            'reviewed_by' => User::factory(),
        ]);
    }

    /**
     * Indicate that the application is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DriverApplicationStatus::REJECTED,
            'reviewed_at' => fake()->dateTimeBetween('-7 days', 'now'),
            'reviewed_by' => User::factory(),
            'rejection_reason' => fake()->sentence(),
        ]);
    }

    /**
     * Indicate that the application is withdrawn.
     */
    public function withdrawn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DriverApplicationStatus::WITHDRAWN,
        ]);
    }
} 