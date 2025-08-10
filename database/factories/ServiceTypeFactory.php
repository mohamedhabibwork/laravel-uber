<?php

namespace Database\Factories;

use App\Models\ServiceType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceType>
 */
class ServiceTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['Standard', 'Premium', 'Economy', 'XL', 'Express', 'Luxury', 'SUV', 'Van'];
        $icons = ['heroicon-o-truck', 'heroicon-o-star', 'heroicon-o-currency-dollar', 'heroicon-o-users', 'heroicon-o-bolt', 'heroicon-o-crown', 'heroicon-o-truck', 'heroicon-o-users'];
        $colors = ['#3B82F6', '#F59E0B', '#10B981', '#8B5CF6', '#EF4444', '#EC4899', '#06B6D4', '#84CC16'];

        return [
            'name' => $this->faker->unique()->randomElement($names),
            'description' => $this->faker->sentence(),
            'icon' => $this->faker->randomElement($icons),
            'color' => $this->faker->randomElement($colors),
            'price_per_km' => $this->faker->randomFloat(2, 1.50, 5.00),
            'waiting_time_free_minutes' => $this->faker->numberBetween(2, 10),
            'waiting_time_price_per_minute' => $this->faker->randomFloat(2, 0.25, 1.00),
            'cancellation_fee' => $this->faker->randomFloat(2, 3.00, 10.00),
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }

    /**
     * Indicate that the service type is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Create a standard service type.
     */
    public function standard(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Standard',
            'description' => 'Standard ride service with comfortable vehicles',
            'icon' => 'heroicon-o-truck',
            'color' => '#3B82F6',
            'price_per_km' => 2.50,
            'waiting_time_free_minutes' => 5,
            'waiting_time_price_per_minute' => 0.50,
            'cancellation_fee' => 5.00,
        ]);
    }

    /**
     * Create a premium service type.
     */
    public function premium(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Premium',
            'description' => 'Premium ride service with luxury vehicles',
            'icon' => 'heroicon-o-star',
            'color' => '#F59E0B',
            'price_per_km' => 4.00,
            'waiting_time_free_minutes' => 10,
            'waiting_time_price_per_minute' => 0.75,
            'cancellation_fee' => 8.00,
        ]);
    }

    /**
     * Create an economy service type.
     */
    public function economy(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Economy',
            'description' => 'Budget-friendly ride service',
            'icon' => 'heroicon-o-currency-dollar',
            'color' => '#10B981',
            'price_per_km' => 1.80,
            'waiting_time_free_minutes' => 3,
            'waiting_time_price_per_minute' => 0.30,
            'cancellation_fee' => 3.00,
        ]);
    }
}
