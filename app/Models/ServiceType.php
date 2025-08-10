<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'color',
        'price_per_km',
        'waiting_time_free_minutes',
        'waiting_time_price_per_minute',
        'cancellation_fee',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_per_km' => 'decimal:2',
        'waiting_time_free_minutes' => 'integer',
        'waiting_time_price_per_minute' => 'decimal:2',
        'cancellation_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        parent::booted();
        
        static::creating(function ($serviceType) {
            if (is_null($serviceType->sort_order)) {
                $serviceType->sort_order = static::max('sort_order') + 1;
            }
        });
    }

    /**
     * Get the drivers that offer this service type.
     */
    public function drivers()
    {
        return $this->belongsToMany(Driver::class, 'driver_service_types');
    }

    /**
     * Get trips that used this service type.
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Scope to get active service types.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Calculate fare based on distance and waiting time.
     */
    public function calculateFare(float $distanceKm, int $waitingMinutes = 0): float
    {
        $baseFare = $distanceKm * $this->price_per_km;
        
        if ($waitingMinutes > $this->waiting_time_free_minutes) {
            $extraWaitingMinutes = $waitingMinutes - $this->waiting_time_free_minutes;
            $waitingFare = $extraWaitingMinutes * $this->waiting_time_price_per_minute;
            $baseFare += $waitingFare;
        }
        
        return round($baseFare, 2);
    }

    /**
     * Get the cancellation fee.
     */
    public function getCancellationFee(): float
    {
        return $this->cancellation_fee;
    }

    /**
     * Get formatted price per km.
     */
    public function getFormattedPricePerKmAttribute(): string
    {
        return '$' . number_format($this->price_per_km, 2) . '/km';
    }

    /**
     * Get formatted waiting time price.
     */
    public function getFormattedWaitingTimePriceAttribute(): string
    {
        return '$' . number_format($this->waiting_time_price_per_minute, 2) . '/min';
    }

    /**
     * Get formatted cancellation fee.
     */
    public function getFormattedCancellationFeeAttribute(): string
    {
        return '$' . number_format($this->cancellation_fee, 2);
    }

    /**
     * Get waiting time description.
     */
    public function getWaitingTimeDescriptionAttribute(): string
    {
        if ($this->waiting_time_free_minutes > 0) {
            return "{$this->waiting_time_free_minutes} min free, then {$this->formatted_waiting_time_price}";
        }
        
        return $this->formatted_waiting_time_price;
    }

    /**
     * Check if service type is available.
     */
    public function isAvailable(): bool
    {
        return $this->is_active && $this->drivers()->active()->exists();
    }

    /**
     * Get available drivers for this service type.
     */
    public function getAvailableDrivers()
    {
        return $this->drivers()->active()->online();
    }

    /**
     * Get estimated fare for a trip.
     */
    public function getEstimatedFare(float $distanceKm, int $estimatedWaitingMinutes = 0): array
    {
        $baseFare = $this->calculateFare($distanceKm, $estimatedWaitingMinutes);
        
        return [
            'base_fare' => $baseFare,
            'distance_km' => $distanceKm,
            'estimated_waiting_minutes' => $estimatedWaitingMinutes,
            'price_per_km' => $this->price_per_km,
            'waiting_time_free_minutes' => $this->waiting_time_free_minutes,
            'waiting_time_price_per_minute' => $this->waiting_time_price_per_minute,
            'cancellation_fee' => $this->cancellation_fee,
        ];
    }
}
