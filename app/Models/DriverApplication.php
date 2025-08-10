<?php

namespace App\Models;

use App\Enums\DriverApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class DriverApplication extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'license_number',
        'license_expiry',
        'vehicle_make',
        'vehicle_model',
        'vehicle_year',
        'vehicle_color',
        'vehicle_license_plate',
        'vehicle_vin',
        'vehicle_type',
        'vehicle_capacity',
        'status',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'rejection_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => DriverApplicationStatus::class,
            'license_expiry' => 'date',
            'vehicle_year' => 'integer',
            'vehicle_capacity' => 'integer',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile()
        ;

        $this->addMediaCollection('personal_id_front')
            ->singleFile()
        ;

        $this->addMediaCollection('personal_id_back')
            ->singleFile()
        ;

        $this->addMediaCollection('driver_license_front')
            ->singleFile()
        ;

        $this->addMediaCollection('driver_license_back')
            ->singleFile()
        ;

        $this->addMediaCollection('car_front')
            ->singleFile()
        ;

        $this->addMediaCollection('car_back')
            ->singleFile()
        ;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === DriverApplicationStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === DriverApplicationStatus::APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === DriverApplicationStatus::REJECTED;
    }

    public function isWithdrawn(): bool
    {
        return $this->status === DriverApplicationStatus::WITHDRAWN;
    }

    // Helper methods for media access
    public function getAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('avatar');
    }

    public function getPersonalIdFrontUrl(): ?string
    {
        return $this->getFirstMediaUrl('personal_id_front');
    }

    public function getPersonalIdBackUrl(): ?string
    {
        return $this->getFirstMediaUrl('personal_id_back');
    }

    public function getDriverLicenseFrontUrl(): ?string
    {
        return $this->getFirstMediaUrl('driver_license_front');
    }

    public function getDriverLicenseBackUrl(): ?string
    {
        return $this->getFirstMediaUrl('driver_license_back');
    }

    public function getCarFrontUrl(): ?string
    {
        return $this->getFirstMediaUrl('car_front');
    }

    public function getCarBackUrl(): ?string
    {
        return $this->getFirstMediaUrl('car_back');
    }
}
