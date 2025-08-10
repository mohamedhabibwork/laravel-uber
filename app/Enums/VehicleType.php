<?php

namespace App\Enums;

enum VehicleType: string
{
    case SEDAN = 'sedan';
    case SUV = 'suv';
    case LUXURY = 'luxury';
    case VAN = 'van';

    public function label(): string
    {
        return match ($this) {
            self::SEDAN => 'Sedan',
            self::SUV => 'SUV',
            self::LUXURY => 'Luxury',
            self::VAN => 'Van',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SEDAN => 'primary',
            self::SUV => 'success',
            self::LUXURY => 'warning',
            self::VAN => 'danger',
        };
    }

    public function capacity(): int
    {
        return match ($this) {
            self::SEDAN => 4,
            self::SUV => 5,
            self::LUXURY => 4,
            self::VAN => 8,
        };
    }

    public static function options(): array
    {
        return [
            self::SEDAN->value => self::SEDAN->label(),
            self::SUV->value => self::SUV->label(),
            self::LUXURY->value => self::LUXURY->label(),
            self::VAN->value => self::VAN->label(),
        ];
    }
} 