<?php

namespace App\Enums;

enum DestinationType: string
{
    case PICKUP = 'pickup';
    case DROPOFF = 'dropoff';
    case WAYPOINT = 'waypoint';

    public function label(): string
    {
        return match ($this) {
            self::PICKUP => 'Pickup',
            self::DROPOFF => 'Dropoff',
            self::WAYPOINT => 'Waypoint',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PICKUP => 'primary',
            self::DROPOFF => 'success',
            self::WAYPOINT => 'warning',
        };
    }

    public function isPickup(): bool
    {
        return $this === self::PICKUP;
    }

    public function isDropoff(): bool
    {
        return $this === self::DROPOFF;
    }

    public function isWaypoint(): bool
    {
        return $this === self::WAYPOINT;
    }

    public static function options(): array
    {
        return [
            self::PICKUP->value => self::PICKUP->label(),
            self::DROPOFF->value => self::DROPOFF->label(),
            self::WAYPOINT->value => self::WAYPOINT->label(),
        ];
    }
} 