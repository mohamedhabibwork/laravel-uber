<?php

namespace App\Enums;

enum LoginType: string
{
    case PASSENGER = 'passenger';
    case DRIVER = 'driver';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::PASSENGER => 'Passenger',
            self::DRIVER => 'Driver',
            self::ADMIN => 'Admin',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PASSENGER => 'primary',
            self::DRIVER => 'success',
            self::ADMIN => 'danger',
        };
    }

    public static function options(): array
    {
        return [
            self::PASSENGER->value => self::PASSENGER->label(),
            self::DRIVER->value => self::DRIVER->label(),
            self::ADMIN->value => self::ADMIN->label(),
        ];
    }
}
