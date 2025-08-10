<?php

namespace App\Filament\Components;

use App\Models\Trip;

class TripMap
{
    public Trip $trip;

    public function __construct(Trip $trip)
    {
        $this->trip = $trip;
    }

    public static function make(Trip $trip): static
    {
        return new static($trip);
    }

    public function getMapData(): array
    {
        return [
            'trip_id' => $this->trip->id,
            'pickup_coordinates' => $this->trip->pickup_coordinates,
            'dropoff_coordinates' => $this->trip->dropoff_coordinates,
            'current_location' => $this->trip->current_location,
            'route_polyline' => $this->trip->route_polyline,
            'markers' => $this->trip->getMapMarkers(),
            'bounds' => $this->trip->getMapBounds(),
            'distance' => $this->trip->getDistanceInKm(),
            'estimated_duration' => $this->trip->getEstimatedDuration(),
        ];
    }
} 