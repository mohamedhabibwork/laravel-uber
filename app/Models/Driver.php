<?php

namespace App\Models;

use App\Enums\DriverStatus;
use App\Traits\HasWallet;
use App\Traits\HasReviews;
use App\Traits\HasAddresses;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes, HasReviews, HasWallet, HasAddresses;

    protected $fillable = [
        'user_id',
        'license_number',
        'license_expiry',
        'status',
        'rating',
        'total_trips',
        'total_earnings',
        'current_location',
        'is_online',
        'last_online_at',
        'default_vehicle_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => DriverStatus::class,
            'current_location' => 'array',
            'license_expiry' => 'date',
            'rating' => 'decimal:2',
            'total_earnings' => 'decimal:2',
            'is_online' => 'boolean',
            'last_online_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function isActive(): bool
    {
        return $this->status === DriverStatus::ACTIVE;
    }

    public function isOnline(): bool
    {
        return $this->is_online && $this->isActive();
    }

    public function getFullNameAttribute(): string
    {
        return $this->user->name ?? 'Unknown Driver';
    }

    public function getFormattedRatingAttribute(): string
    {
        return number_format($this->rating, 1) . '/5.0';
    }

    public function getFormattedTotalEarningsAttribute(): string
    {
        return '$' . number_format($this->total_earnings, 2);
    }
}
