<?php

namespace App\Models;

use App\Enums\TripStatus;
use App\Traits\HasReviews;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use HasFactory, SoftDeletes, HasReviews;

    protected $fillable = [
        'passenger_id',
        'driver_id',
        'vehicle_id',
        'service_type_id',
        'pickup_location',
        'dropoff_location',
        'pickup_coordinates',
        'dropoff_coordinates',
        'current_location',
        'route_polyline',
        'pickup_time',
        'dropoff_time',
        'status',
        'fare_amount',
        'distance',
        'duration',
        'payment_method',
        'payment_status',
        'cancellation_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TripStatus::class,
            'distance' => 'decimal:2',
            'fare' => 'decimal:2',
            'driver_earnings' => 'decimal:2',
            'platform_fee' => 'decimal:2',
            'requested_at' => 'datetime',
            'accepted_at' => 'datetime',
            'started_at' => 'datetime',
            'fare_amount' => 'decimal:2',
            'duration' => 'integer',
            'pickup_time' => 'datetime',
            'dropoff_time' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'pickup_coordinates' => 'array',
            'dropoff_coordinates' => 'array',
            'current_location' => 'array',
            'route_polyline' => 'array',
        ];
    }

    /**
     * Get the passenger for this trip.
     */
    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    /**
     * Get the driver for this trip.
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the vehicle used for this trip.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the service type for this trip.
     */
    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    /**
     * Get the destinations for this trip.
     */
    public function destinations()
    {
        return $this->hasMany(TripDestination::class)->orderBy('sequence');
    }

    /**
     * Get the pickup destinations for this trip.
     */
    public function pickupDestinations()
    {
        return $this->hasMany(TripDestination::class)->where('type', 'pickup')->orderBy('sequence');
    }

    /**
     * Get the dropoff destinations for this trip.
     */
    public function dropoffDestinations()
    {
        return $this->hasMany(TripDestination::class)->where('type', 'dropoff')->orderBy('sequence');
    }

    /**
     * Get the waypoint destinations for this trip.
     */
    public function waypointDestinations()
    {
        return $this->hasMany(TripDestination::class)->where('type', 'waypoint')->orderBy('sequence');
    }

    /**
     * Check if trip is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status->isCompleted();
    }

    /**
     * Check if trip is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status->isCancelled();
    }

    /**
     * Check if trip is in progress.
     */
    public function isInProgress(): bool
    {
        return $this->status->isInProgress();
    }

    /**
     * Check if trip is in pre-trip phase.
     */
    public function isPreTrip(): bool
    {
        return $this->status->isPreTrip();
    }

    /**
     * Check if trip is in active phase.
     */
    public function isActiveTrip(): bool
    {
        return $this->status->isActiveTrip();
    }

    /**
     * Check if trip is in post-trip phase.
     */
    public function isPostTrip(): bool
    {
        return $this->status->isPostTrip();
    }

    /**
     * Generate pin code for trip acceptance.
     */
    public function generatePinCode(): string
    {
        $this->update(['pin_code' => str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT)]);
        return $this->pin_code;
    }

    /**
     * Verify pin code for trip acceptance.
     */
    public function verifyPinCode(string $pinCode): bool
    {
        return $this->pin_code === $pinCode;
    }

    /**
     * Get the trip duration in minutes.
     */
    public function getDurationAttribute(): ?int
    {
        if ($this->pickup_time && $this->dropoff_time) {
            return $this->pickup_time->diffInMinutes($this->dropoff_time);
        }
        return null;
    }

    /**
     * Get pickup coordinates as array.
     */
    public function getPickupCoordinatesAttribute(): ?array
    {
        if (!$this->attributes['pickup_coordinates']) {
            return null;
        }
        return $this->attributes['pickup_coordinates'];
    }

    /**
     * Get dropoff coordinates as array.
     */
    public function getDropoffCoordinatesAttribute(): ?array
    {
        if (!$this->attributes['dropoff_coordinates']) {
            return null;
        }
        return $this->attributes['dropoff_coordinates'];
    }

    /**
     * Get current location coordinates.
     */
    public function getCurrentLocationAttribute(): ?array
    {
        if (!$this->attributes['current_location']) {
            return null;
        }
        return $this->attributes['current_location'];
    }

    /**
     * Check if trip has pickup coordinates.
     */
    public function hasPickupCoordinates(): bool
    {
        return !is_null($this->pickup_coordinates);
    }

    /**
     * Check if trip has dropoff coordinates.
     */
    public function hasDropoffCoordinates(): bool
    {
        return !is_null($this->dropoff_coordinates);
    }

    /**
     * Check if trip has current location.
     */
    public function hasCurrentLocation(): bool
    {
        return !is_null($this->current_location);
    }

    /**
     * Check if trip has route polyline.
     */
    public function hasRoutePolyline(): bool
    {
        return !is_null($this->route_polyline);
    }

    /**
     * Get trip distance in kilometers.
     */
    public function getDistanceInKm(): float
    {
        if ($this->distance) {
            return (float) $this->distance;
        }

        if ($this->hasPickupCoordinates() && $this->hasDropoffCoordinates()) {
            return $this->calculateDistance(
                $this->pickup_coordinates['latitude'],
                $this->pickup_coordinates['longitude'],
                $this->dropoff_coordinates['latitude'],
                $this->dropoff_coordinates['longitude']
            );
        }

        return 0;
    }

    /**
     * Calculate distance between two coordinates in kilometers.
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        return $miles * 1.609344; // Convert to kilometers
    }

    /**
     * Get estimated trip duration in minutes.
     */
    public function getEstimatedDuration(): int
    {
        $distance = $this->getDistanceInKm();
        // Assume average speed of 30 km/h in city traffic
        $averageSpeed = 30; // km/h
        $durationHours = $distance / $averageSpeed;
        return (int) ($durationHours * 60);
    }

    /**
     * Get map markers for this trip.
     */
    public function getMapMarkers(): array
    {
        $markers = [];

        if ($this->hasPickupCoordinates()) {
            $markers[] = [
                'position' => $this->pickup_coordinates,
                'title' => 'Pickup Location',
                'icon' => 'pickup',
                'color' => '#10B981',
            ];
        }

        if ($this->hasDropoffCoordinates()) {
            $markers[] = [
                'position' => $this->dropoff_coordinates,
                'title' => 'Dropoff Location',
                'icon' => 'dropoff',
                'color' => '#EF4444',
            ];
        }

        if ($this->hasCurrentLocation()) {
            $markers[] = [
                'position' => $this->current_location,
                'title' => 'Current Location',
                'icon' => 'current',
                'color' => '#3B82F6',
            ];
        }

        return $markers;
    }

    /**
     * Get map bounds for this trip.
     */
    public function getMapBounds(): ?array
    {
        $coordinates = [];

        if ($this->hasPickupCoordinates()) {
            $coordinates[] = $this->pickup_coordinates;
        }

        if ($this->hasDropoffCoordinates()) {
            $coordinates[] = $this->dropoff_coordinates;
        }

        if ($this->hasCurrentLocation()) {
            $coordinates[] = $this->current_location;
        }

        if (empty($coordinates)) {
            return null;
        }

        $lats = array_column($coordinates, 'latitude');
        $lngs = array_column($coordinates, 'longitude');

        return [
            'north' => max($lats),
            'south' => min($lats),
            'east' => max($lngs),
            'west' => min($lngs),
        ];
    }

    /**
     * Get trip route as polyline.
     */
    public function getRoutePolyline(): ?array
    {
        return $this->route_polyline;
    }

    /**
     * Update current location.
     */
    public function updateCurrentLocation(float $latitude, float $longitude): void
    {
        $this->update([
            'current_location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'timestamp' => now()->toISOString(),
            ],
        ]);
    }

    /**
     * Set pickup coordinates.
     */
    public function setPickupCoordinates(float $latitude, float $longitude): void
    {
        $this->update([
            'pickup_coordinates' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ]);
    }

    /**
     * Set dropoff coordinates.
     */
    public function setDropoffCoordinates(float $latitude, float $longitude): void
    {
        $this->update([
            'dropoff_coordinates' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ]);
    }

    /**
     * Set route polyline.
     */
    public function setRoutePolyline(array $polyline): void
    {
        $this->update([
            'route_polyline' => $polyline,
        ]);
    }
}
