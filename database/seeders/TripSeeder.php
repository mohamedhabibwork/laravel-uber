<?php

namespace Database\Seeders;

use App\Enums\TripStatus;
use App\Enums\LoginType;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $passengers = User::where('login_type', LoginType::PASSENGER->value)->cursor();
        $drivers = Driver::all();
        $vehicles = Vehicle::all();

        $locations = [
            ['pickup' => 'Central Park, New York', 'dropoff' => 'Times Square, New York'],
            ['pickup' => 'Brooklyn Bridge, New York', 'dropoff' => 'Empire State Building, New York'],
            ['pickup' => 'Statue of Liberty, New York', 'dropoff' => 'Central Park, New York'],
            ['pickup' => 'Manhattan Bridge, New York', 'dropoff' => 'Brooklyn Bridge, New York'],
            ['pickup' => 'Grand Central Terminal, New York', 'dropoff' => 'Penn Station, New York'],
        ];

        $statuses = [
            TripStatus::COMPLETED_PAID->value,
            TripStatus::TRIP_STARTED->value,
            TripStatus::DRIVER_ACCEPTED->value,
            TripStatus::REQUESTED->value,
            TripStatus::RIDER_CANCELED->value,
            TripStatus::DRIVER_CANCELED->value,
        ];

        for ($i = 0; $i < 20; $i++) {
            $passenger = $passengers->random();
            $driver = $drivers->random();
            $vehicle = $vehicles->where('driver_id', $driver->id)->first();
            $location = $locations[array_rand($locations)];
            $status = $statuses[array_rand($statuses)];

            $trip = Trip::create([
                'passenger_id' => $passenger->id,
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_number' => fake()->unique()->regexify('TRIP-[A-Z0-9]{8}'),
                'status' => $status,
                'distance' => fake()->randomFloat(2, 0.5, 5.0), // 0.5 to 5.0 km
                'fare' => fake()->randomFloat(2, 10.00, 50.00), // $10.00 to $50.00
                'driver_earnings' => fake()->randomFloat(2, 8.00, 40.00), // $8.00 to $40.00
                'platform_fee' => fake()->randomFloat(2, 2.00, 10.00), // $2.00 to $10.00
                'requested_at' => fake()->dateTimeBetween('-30 days', 'now'),
            ]);

            // Set timestamps based on status
            if (in_array($status, [TripStatus::DRIVER_ACCEPTED->value, TripStatus::TRIP_STARTED->value, TripStatus::COMPLETED_PAID->value])) {
                $trip->update(['accepted_at' => $trip->requested_at->addMinutes(rand(1, 5))]);
            }

            if (in_array($status, [TripStatus::TRIP_STARTED->value, TripStatus::COMPLETED_PAID->value])) {
                $trip->update(['started_at' => $trip->accepted_at->addMinutes(rand(1, 10))]);
            }

            if ($status === TripStatus::COMPLETED_PAID->value) {
                $trip->update(['completed_at' => $trip->started_at->addMinutes(rand(10, 45))]);
            }

            if (in_array($status, [TripStatus::RIDER_CANCELED->value, TripStatus::DRIVER_CANCELED->value])) {
                $trip->update(['cancelled_at' => $trip->requested_at->addMinutes(rand(1, 10))]);
            }
        }
    }
}
