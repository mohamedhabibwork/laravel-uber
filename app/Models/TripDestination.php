<?php

namespace App\Models;

use App\Enums\DestinationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TripDestination extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trip_id',
        'address',
        'location',
        'sequence',
        'type',
        'arrived_at',
        'departed_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => DestinationType::class,
            'location' => 'array',
            'arrived_at' => 'datetime',
            'departed_at' => 'datetime',
        ];
    }

    /**
     * Get the trip that owns this destination.
     */
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Check if destination is a pickup point.
     */
    public function isPickup(): bool
    {
        return $this->type === DestinationType::PICKUP;
    }

    /**
     * Check if destination is a dropoff point.
     */
    public function isDropoff(): bool
    {
        return $this->type === DestinationType::DROPOFF;
    }

    /**
     * Check if destination is a waypoint.
     */
    public function isWaypoint(): bool
    {
        return $this->type === DestinationType::WAYPOINT;
    }
}
