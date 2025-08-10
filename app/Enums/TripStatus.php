<?php

namespace App\Enums;

enum TripStatus: string
{
    // Pre-Trip Statuses
    case REQUESTED = 'requested';
    case DISPATCHED = 'dispatched';
    case DRIVER_ACCEPTED = 'driver_accepted';
    case DRIVER_ARRIVING = 'driver_arriving';
    case DRIVER_ARRIVED = 'driver_arrived';
    case NO_SHOW_PENDING = 'no_show_pending';

        // Active Trip Statuses
    case TRIP_STARTED = 'trip_started';
    case DRIVER_EN_ROUTE_TO_DROPOFF = 'driver_en_route_to_dropoff';
    case COMPLETED = 'completed';

        // Cancelled Trip Statuses
    case RIDER_CANCELED = 'rider_canceled';
    case DRIVER_CANCELED = 'driver_canceled';
    case NO_DRIVER_AVAILABLE = 'no_driver_available';
    case AUTO_CANCELLED_NO_SHOW = 'auto_cancelled_no_show';
    case SYSTEM_CANCELLED = 'system_cancelled';

        // Post-Trip Statuses
    case COMPLETED_PAID = 'completed_paid';
    case COMPLETED_UNPAID = 'completed_unpaid';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match ($this) {
            // Pre-Trip Statuses
            self::REQUESTED => 'Requested',
            self::DISPATCHED => 'Dispatched',
            self::DRIVER_ACCEPTED => 'Driver Accepted',
            self::DRIVER_ARRIVING => 'Driver Arriving',
            self::DRIVER_ARRIVED => 'Driver Arrived',
            self::NO_SHOW_PENDING => 'No Show Pending',

            // Active Trip Statuses
            self::TRIP_STARTED => 'Trip Started',
            self::DRIVER_EN_ROUTE_TO_DROPOFF => 'En Route to Dropoff',
            self::COMPLETED => 'Completed',

            // Cancelled Trip Statuses
            self::RIDER_CANCELED => 'Rider Canceled',
            self::DRIVER_CANCELED => 'Driver Canceled',
            self::NO_DRIVER_AVAILABLE => 'No Driver Available',
            self::AUTO_CANCELLED_NO_SHOW => 'Auto Cancelled (No Show)',
            self::SYSTEM_CANCELLED => 'System Cancelled',

            // Post-Trip Statuses
            self::COMPLETED_PAID => 'Completed (Paid)',
            self::COMPLETED_UNPAID => 'Completed (Unpaid)',
            self::REFUNDED => 'Refunded',
        };
    }

    public function color(): string
    {
        return match ($this) {
            // Pre-Trip Statuses
            self::REQUESTED => 'warning',
            self::DISPATCHED => 'info',
            self::DRIVER_ACCEPTED => 'primary',
            self::DRIVER_ARRIVING => 'primary',
            self::DRIVER_ARRIVED => 'success',
            self::NO_SHOW_PENDING => 'warning',

            // Active Trip Statuses
            self::TRIP_STARTED => 'primary',
            self::DRIVER_EN_ROUTE_TO_DROPOFF => 'primary',
            self::COMPLETED => 'success',

            // Cancelled Trip Statuses
            self::RIDER_CANCELED => 'danger',
            self::DRIVER_CANCELED => 'danger',
            self::NO_DRIVER_AVAILABLE => 'gray',
            self::AUTO_CANCELLED_NO_SHOW => 'danger',
            self::SYSTEM_CANCELLED => 'gray',

            // Post-Trip Statuses
            self::COMPLETED_PAID => 'success',
            self::COMPLETED_UNPAID => 'warning',
            self::REFUNDED => 'info',
        };
    }

    public function isCompleted(): bool
    {
        return in_array($this, [self::COMPLETED, self::COMPLETED_PAID, self::COMPLETED_UNPAID]);
    }

    public function isCancelled(): bool
    {
        return in_array($this, [
            self::RIDER_CANCELED,
            self::DRIVER_CANCELED,
            self::NO_DRIVER_AVAILABLE,
            self::AUTO_CANCELLED_NO_SHOW,
            self::SYSTEM_CANCELLED,
        ]);
    }

    public function isInProgress(): bool
    {
        return in_array($this, [
            self::TRIP_STARTED,
            self::DRIVER_EN_ROUTE_TO_DROPOFF,
        ]);
    }

    public function isPreTrip(): bool
    {
        return in_array($this, [
            self::REQUESTED,
            self::DISPATCHED,
            self::DRIVER_ACCEPTED,
            self::DRIVER_ARRIVING,
            self::DRIVER_ARRIVED,
            self::NO_SHOW_PENDING,
        ]);
    }

    public function isActiveTrip(): bool
    {
        return in_array($this, [
            self::TRIP_STARTED,
            self::DRIVER_EN_ROUTE_TO_DROPOFF,
        ]);
    }

    public function isPostTrip(): bool
    {
        return in_array($this, [
            self::COMPLETED,
            self::COMPLETED_PAID,
            self::COMPLETED_UNPAID,
            self::REFUNDED,
        ]);
    }

    public static function options(): array
    {
        return [
            // Pre-Trip Statuses
            self::REQUESTED->value => self::REQUESTED->label(),
            self::DISPATCHED->value => self::DISPATCHED->label(),
            self::DRIVER_ACCEPTED->value => self::DRIVER_ACCEPTED->label(),
            self::DRIVER_ARRIVING->value => self::DRIVER_ARRIVING->label(),
            self::DRIVER_ARRIVED->value => self::DRIVER_ARRIVED->label(),
            self::NO_SHOW_PENDING->value => self::NO_SHOW_PENDING->label(),

            // Active Trip Statuses
            self::TRIP_STARTED->value => self::TRIP_STARTED->label(),
            self::DRIVER_EN_ROUTE_TO_DROPOFF->value => self::DRIVER_EN_ROUTE_TO_DROPOFF->label(),
            self::COMPLETED->value => self::COMPLETED->label(),

            // Cancelled Trip Statuses
            self::RIDER_CANCELED->value => self::RIDER_CANCELED->label(),
            self::DRIVER_CANCELED->value => self::DRIVER_CANCELED->label(),
            self::NO_DRIVER_AVAILABLE->value => self::NO_DRIVER_AVAILABLE->label(),
            self::AUTO_CANCELLED_NO_SHOW->value => self::AUTO_CANCELLED_NO_SHOW->label(),
            self::SYSTEM_CANCELLED->value => self::SYSTEM_CANCELLED->label(),

            // Post-Trip Statuses
            self::COMPLETED_PAID->value => self::COMPLETED_PAID->label(),
            self::COMPLETED_UNPAID->value => self::COMPLETED_UNPAID->label(),
            self::REFUNDED->value => self::REFUNDED->label(),
        ];
    }
}
