<?php

namespace App\Enums;

enum DriverStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case SUSPENDED = 'suspended';
    case PENDING = 'pending';
    case REJECTED = 'rejected';
    case BANNED = 'banned';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::SUSPENDED => 'Suspended',
            self::PENDING => 'Pending',
            self::REJECTED => 'Rejected',
            self::BANNED => 'Banned',
            default => 'Unknown',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'warning',
            self::SUSPENDED => 'danger',
            self::PENDING => 'warning',
            self::REJECTED => 'danger',
            self::BANNED => 'danger',
            default => 'secondary',
        };
    }

    public static function options(): array
    {
        return [
            self::ACTIVE->value => self::ACTIVE->label(),
            self::INACTIVE->value => self::INACTIVE->label(),
            self::SUSPENDED->value => self::SUSPENDED->label(),
            self::PENDING->value => self::PENDING->label(),
            self::REJECTED->value => self::REJECTED->label(),
            self::BANNED->value => self::BANNED->label(),
        ];
    }
} 