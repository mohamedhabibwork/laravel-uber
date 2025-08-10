<?php

namespace App\Models;

use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'driver_id',
        'make',
        'model',
        'year',
        'color',
        'license_plate',
        'vin',
        'vehicle_type',
        'capacity',
        'is_active',
        'registration_expiry',
        'insurance_expiry',
    ];

    protected function casts(): array
    {
        return [
            'vehicle_type' => VehicleType::class,
            'capacity' => 'integer',
            'is_active' => 'boolean',
            'registration_expiry' => 'date',
            'insurance_expiry' => 'date',
        ];
    }

    /**
     * Get the driver that owns this vehicle.
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the trips for this vehicle.
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Check if vehicle is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Get the full vehicle name.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->year} {$this->make} {$this->model}";
    }
}
