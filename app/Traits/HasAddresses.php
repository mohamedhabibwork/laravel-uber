<?php

namespace App\Traits;

use App\Models\Address;

trait HasAddresses
{
    /**
     * Get the model's addresses.
     */
    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    /**
     * Get the model's default address.
     */
    public function defaultAddress()
    {
        return $this->morphOne(Address::class, 'addressable')->where('is_default', true);
    }

    /**
     * Get the model's active addresses.
     */
    public function activeAddresses()
    {
        return $this->addresses()->where('is_active', true);
    }

    /**
     * Get addresses by type.
     */
    public function addressesByType($type)
    {
        return $this->addresses()->where('type', $type);
    }

    /**
     * Get home addresses.
     */
    public function homeAddresses()
    {
        return $this->addressesByType('home');
    }

    /**
     * Get work addresses.
     */
    public function workAddresses()
    {
        return $this->addressesByType('work');
    }

    /**
     * Get other addresses.
     */
    public function otherAddresses()
    {
        return $this->addressesByType('other');
    }

    /**
     * Check if model has any addresses.
     */
    public function hasAddresses(): bool
    {
        return $this->addresses()->exists();
    }

    /**
     * Check if model has a default address.
     */
    public function hasDefaultAddress(): bool
    {
        return $this->defaultAddress()->exists();
    }

    /**
     * Check if model has addresses of a specific type.
     */
    public function hasAddressesOfType($type): bool
    {
        return $this->addressesByType($type)->exists();
    }

    /**
     * Get the first address of a specific type.
     */
    public function getAddressOfType($type)
    {
        return $this->addressesByType($type)->first();
    }

    /**
     * Add an address to the model.
     */
    public function addAddress(array $attributes): Address
    {
        return $this->addresses()->create($attributes);
    }

    /**
     * Set an address as default.
     */
    public function setDefaultAddress(Address $address): void
    {
        // Remove default from other addresses
        $this->addresses()->update(['is_default' => false]);
        
        // Set this address as default
        $address->update(['is_default' => true]);
    }

    /**
     * Get the primary address (default or first active).
     */
    public function getPrimaryAddress()
    {
        return $this->defaultAddress()->first() ?? $this->activeAddresses()->first();
    }

    /**
     * Get formatted primary address.
     */
    public function getPrimaryAddressFormatted(): ?string
    {
        $address = $this->getPrimaryAddress();
        return $address ? $address->full_address : null;
    }

    /**
     * Get all addresses as a collection with type grouping.
     */
    public function getAddressesByType()
    {
        return $this->addresses()
            ->get()
            ->groupBy('type');
    }

    /**
     * Check if model has coordinates in any address.
     */
    public function hasAddressWithCoordinates(): bool
    {
        return $this->addresses()
            ->whereNotNull('location')
            ->exists();
    }

    /**
     * Get all addresses with coordinates.
     */
    public function getAddressesWithCoordinates()
    {
        return $this->addresses()
            ->whereNotNull('location')
            ->get();
    }

    /**
     * Get the nearest address to given coordinates.
     */
    public function getNearestAddress($latitude, $longitude)
    {
        return $this->addresses()
            ->whereNotNull('location')
            ->get()
            ->sortBy(function ($address) use ($latitude, $longitude) {
                $addressLat = $address->location['latitude'] ?? 0;
                $addressLng = $address->location['longitude'] ?? 0;
                
                return sqrt(
                    pow($latitude - $addressLat, 2) + 
                    pow($longitude - $addressLng, 2)
                );
            })
            ->first();
    }

    /**
     * Calculate total distance between all addresses.
     */
    public function getTotalAddressDistance(): float
    {
        $addresses = $this->getAddressesWithCoordinates();
        
        if ($addresses->count() < 2) {
            return 0;
        }

        $totalDistance = 0;
        $addressesArray = $addresses->toArray();

        for ($i = 0; $i < count($addressesArray) - 1; $i++) {
            $address1 = $addressesArray[$i];
            $address2 = $addressesArray[$i + 1];
            
            $totalDistance += $this->calculateDistance(
                $address1['location']['latitude'],
                $address1['location']['longitude'],
                $address2['location']['latitude'],
                $address2['location']['longitude']
            );
        }

        return $totalDistance;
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
} 