<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['home', 'work', 'other'];
        $cities = ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'San Jose'];
        $states = ['NY', 'CA', 'IL', 'TX', 'AZ', 'PA', 'FL', 'OH', 'GA', 'NC'];

        $latitude = $this->faker->latitude(25, 50);
        $longitude = $this->faker->longitude(-125, -65);

        return [
            'addressable_type' => User::class,
            'addressable_id' => User::factory(),
            'type' => $this->faker->randomElement($types),
            'name' => $this->faker->optional()->words(2, true),
            'street_address' => $this->faker->streetAddress(),
            'city' => $this->faker->randomElement($cities),
            'state' => $this->faker->randomElement($states),
            'postal_code' => $this->faker->postcode(),
            'country' => 'US',
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'is_default' => false,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that this is a home address.
     */
    public function home(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'home',
            'name' => 'Home',
        ]);
    }

    /**
     * Indicate that this is a work address.
     */
    public function work(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'work',
            'name' => 'Work',
        ]);
    }

    /**
     * Indicate that this is the default address.
     */
    public function default(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_default' => true,
        ]);
    }

    /**
     * Indicate that this address is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }
}
