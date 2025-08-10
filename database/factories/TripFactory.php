<?php

namespace Database\Factories;

use App\Enums\TripStatus;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'passenger_id' => User::factory(),
            'driver_id' => Driver::factory(),
            'vehicle_id' => Vehicle::factory(),
            'trip_number' => 'TRIP-' . fake()->unique()->numberBetween(100000, 999999),
            'pickup_location' => fake()->address(),
            'dropoff_location' => fake()->address(),
            'pickup_time' => fake()->dateTimeBetween('-30 days', 'now'),
            'dropoff_time' => null,
            'status' => TripStatus::REQUESTED,
            'requested_at' => now(),
            'fare_amount' => fake()->randomFloat(2, 10.00, 50.00),
            'distance' => fake()->randomFloat(2, 0.5, 5.0),
            'duration' => fake()->numberBetween(10, 60),
            'payment_method' => fake()->randomElement(['cash', 'card', 'wallet']),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'failed']),
            'cancellation_reason' => null,
            'cancelled_by' => null,
            'cancelled_at' => null,
        ];
    }

    /**
     * Indicate that the trip is dispatched.
     */
    public function dispatched(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DISPATCHED,
        ]);
    }

    /**
     * Indicate that the trip is driver accepted.
     */
    public function driverAccepted(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DRIVER_ACCEPTED,
        ]);
    }

    /**
     * Indicate that the trip is driver arriving.
     */
    public function driverArriving(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DRIVER_ARRIVING,
        ]);
    }

    /**
     * Indicate that the trip is driver arrived.
     */
    public function driverArrived(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DRIVER_ARRIVED,
        ]);
    }

    /**
     * Indicate that the trip is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::TRIP_STARTED,
            'pickup_time' => now()->subMinutes(5),
        ]);
    }

    /**
     * Indicate that the trip is en route to dropoff.
     */
    public function enRouteToDropoff(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DRIVER_EN_ROUTE_TO_DROPOFF,
            'pickup_time' => now()->subMinutes(20),
        ]);
    }

    /**
     * Indicate that the trip is completed.
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::COMPLETED_PAID,
            'pickup_time' => now()->subMinutes(30),
            'dropoff_time' => now(),
            'payment_status' => 'paid',
        ]);
    }

    /**
     * Indicate that the trip is completed but unpaid.
     */
    public function completedUnpaid(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::COMPLETED_UNPAID,
            'pickup_time' => now()->subMinutes(30),
            'dropoff_time' => now(),
            'payment_status' => 'pending',
        ]);
    }

    /**
     * Indicate that the trip is refunded.
     */
    public function refunded(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::REFUNDED,
            'pickup_time' => now()->subMinutes(30),
            'dropoff_time' => now(),
            'payment_status' => 'refunded',
        ]);
    }

    /**
     * Indicate that the trip is rider cancelled.
     */
    public function riderCancelled(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::RIDER_CANCELED,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Rider cancelled the trip',
            'cancelled_by' => 'passenger',
        ]);
    }

    /**
     * Indicate that the trip is driver cancelled.
     */
    public function driverCancelled(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::DRIVER_CANCELED,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Driver cancelled the trip',
            'cancelled_by' => 'driver',
        ]);
    }

    /**
     * Indicate that the trip is system cancelled.
     */
    public function systemCancelled(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::SYSTEM_CANCELLED,
            'cancelled_at' => now(),
            'cancellation_reason' => 'System cancelled the trip',
            'cancelled_by' => 'system',
        ]);
    }

    /**
     * Indicate that the trip has no driver available.
     */
    public function noDriverAvailable(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::NO_DRIVER_AVAILABLE,
            'cancelled_at' => now(),
            'cancellation_reason' => 'No driver available',
            'cancelled_by' => 'system',
        ]);
    }

    /**
     * Indicate that the trip is auto cancelled due to no show.
     */
    public function autoCancelledNoShow(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TripStatus::AUTO_CANCELLED_NO_SHOW,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Auto cancelled due to no show',
            'cancelled_by' => 'system',
        ]);
    }
}
