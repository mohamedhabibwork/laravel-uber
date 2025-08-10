<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'addressable_type',
        'addressable_id',
        'type', // home, work, other
        'name', // Address name/label
        'street_address',
        'city',
        'state',
        'postal_code',
        'country',
        'location',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'location' => 'array',
    ];

    protected static function booted()
    {
        parent::booted();

        // Ensure only one default address per addressable
        static::creating(function ($address) {
            if ($address->is_default) {
                static::where('addressable_type', $address->addressable_type)
                    ->where('addressable_id', $address->addressable_id)
                    ->update(['is_default' => false]);
            }
        });

        static::updating(function ($address) {
            if ($address->is_default && $address->isDirty('is_default')) {
                static::where('addressable_type', $address->addressable_type)
                    ->where('addressable_id', $address->addressable_id)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }
        });
    }

    /**
     * Get the parent addressable model.
     */
    public function addressable()
    {
        return $this->morphTo();
    }

    /**
     * Get the full address as a string.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street_address,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get the short address (city, state).
     */
    public function getShortAddressAttribute(): string
    {
        $parts = array_filter([
            $this->city,
            $this->state,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get coordinates as array.
     */
    public function getCoordinatesAttribute(): array
    {
        return [
            'lat' => $this->location['latitude'],
            'lng' => $this->location['longitude'],
        ];
    }

    /**
     * Scope to get default addresses.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope to get active addresses.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get addresses by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Set this address as default.
     */
    public function setAsDefault(): void
    {
        static::where('addressable_type', $this->addressable_type)
            ->where('addressable_id', $this->addressable_id)
            ->update(['is_default' => false]);

        $this->update(['is_default' => true]);
    }

    /**
     * Check if address has coordinates.
     */
    public function hasCoordinates(): bool
    {
        return !is_null($this->location['latitude']) && !is_null($this->location['longitude']);
    }

    /**
     * Get distance to another address in kilometers.
     */
    public function distanceTo(Address $address): float
    {
        if (!$this->hasCoordinates() || !$address->hasCoordinates()) {
            return 0;
        }

        $lat1 = $this->location['latitude'];
        $lon1 = $this->location['longitude'];
        $lat2 = $address->location['latitude'];
        $lon2 = $address->location['longitude'];

        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        return $miles * 1.609344; // Convert to kilometers
    }
}
