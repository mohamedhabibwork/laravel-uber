<?php

namespace App\Models;

use App\Enums\LoginType;
use App\Traits\HasWallet;
use App\Traits\HasReviews;
use App\Traits\HasAddresses;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements HasMedia
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles, InteractsWithMedia, LogsActivity, HasApiTokens, HasWallet, HasReviews, HasAddresses;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'pin_code',
        'login_type',
        'is_active',
        'email_verified_at',
        'phone_verified_at',
        'password',
        'remember_token',
        'referral_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'login_type' => LoginType::class,
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'phone' => \Propaganistas\LaravelPhone\Casts\E164PhoneNumberCast::class,
        ];
    }

    protected static function booted()
    {
        parent::booted();
        static::creating(function ($user) {
            if (empty($user->referral_code)) {
                do {
                    $code = mb_strtoupper('REF-' . fake()->regexify('[A-Z0-9]{8}'));
                } while (self::where('referral_code', $code)->exists());
                $user->referral_code = $code;
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile();
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    public function driverApplication()
    {
        return $this->hasOne(DriverApplication::class);
    }

    public function driverApplications()
    {
        return $this->hasMany(DriverApplication::class);
    }

    public function transactions()
    {
        return $this->hasManyThrough(Transaction::class, Wallet::class, 'walletable_id', 'wallet_id')
            ->where('walletable_type', User::class);
    }

    public function tripsAsPassenger()
    {
        return $this->hasMany(Trip::class, 'passenger_id');
    }

    public function tripsAsDriver()
    {
        return $this->hasManyThrough(Trip::class, Driver::class, 'user_id', 'driver_id');
    }

    public function reviewedApplications()
    {
        return $this->hasMany(DriverApplication::class, 'reviewed_by');
    }

    public function isPassenger(): bool
    {
        return $this->login_type === LoginType::PASSENGER;
    }

    public function isDriver(): bool
    {
        return $this->login_type === LoginType::DRIVER;
    }

    public function isAdmin(): bool
    {
        return $this->login_type === LoginType::ADMIN;
    }

    public function hasDriverProfile(): bool
    {
        return $this->driver()->exists();
    }

    public function hasPendingApplication(): bool
    {
        return $this->driverApplication()->where('status', 'pending')->exists();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'login_type', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'passenger_id');
    }

    public function getAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('avatar');
    }
}
