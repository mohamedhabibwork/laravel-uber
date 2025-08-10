<?php

namespace Database\Factories;

use App\Enums\DestinationType;
use App\Models\Trip;
use App\Models\TripDestination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TripDestination>
 */
class TripDestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'trip_id' => Trip::factory(),
            'address' => fake()->address(),
            'location' => [
                'lat' => fake()->latitude(),
                'lng' => fake()->longitude(),
            ],
            'sequence' => 1,
            'type' => DestinationType::PICKUP,
            'arrived_at' => null,
            'departed_at' => null,
        ];
    }

    /**
     * Indicate that the destination is a pickup point.
     */
    public function pickup(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => DestinationType::PICKUP,
            'sequence' => 1,
        ]);
    }

    /**
     * Indicate that the destination is a dropoff point.
     */
    public function dropoff(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => DestinationType::DROPOFF,
            'sequence' => 2,
        ]);
    }

    /**
     * Indicate that the destination is a waypoint.
     */
    public function waypoint(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => DestinationType::WAYPOINT,
            'sequence' => 3,
        ]);
    }
}
