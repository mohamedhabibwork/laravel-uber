<?php

namespace Database\Seeders;

use App\Enums\DestinationType;
use App\Models\Trip;
use App\Models\TripDestination;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trips = Trip::all();

        foreach ($trips as $trip) {
            // Create pickup destination
            TripDestination::create([
                'trip_id' => $trip->id,
                'address' => fake()->address(),
                'location' => [
                    'lat' => fake()->latitude(),
                    'lng' => fake()->longitude(),
                ],
                'sequence' => 1,
                'type' => DestinationType::PICKUP,
                'arrived_at' => $trip->accepted_at,
                'departed_at' => $trip->started_at,
            ]);

            // Create dropoff destination
            TripDestination::create([
                'trip_id' => $trip->id,
                'address' => fake()->address(),
                'location' => [
                    'lat' => fake()->latitude(),
                    'lng' => fake()->longitude(),
                ],
                'sequence' => 2,
                'type' => DestinationType::DROPOFF,
                'arrived_at' => $trip->completed_at,
                'departed_at' => null,
            ]);

            // Randomly add waypoints for some trips
            if (fake()->boolean(30)) {
                TripDestination::create([
                    'trip_id' => $trip->id,
                    'address' => fake()->address(),
                    'location' => [
                        'lat' => fake()->latitude(),
                        'lng' => fake()->longitude(),
                    ],
                    'sequence' => 3,
                    'type' => DestinationType::WAYPOINT,
                    'arrived_at' => null,
                    'departed_at' => null,
                ]);
            }
        }
    }
}
