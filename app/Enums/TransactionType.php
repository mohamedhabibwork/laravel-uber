<?php

namespace App\Enums;

enum TransactionType: string
{
    // Wallet Operations
    case DEPOSIT = 'deposit';
    case WITHDRAWAL = 'withdrawal';
    case TRANSFER = 'transfer';
    case BALANCE_ADJUSTMENT = 'balance_adjustment';

        // Trip Payments
    case TRIP_PAYMENT = 'trip_payment';
    case TRIP_REFUND = 'trip_refund';
    case TRIP_FEE = 'trip_fee';
    case TRIP_BONUS = 'trip_bonus';
    case TRIP_CANCELLATION_FEE = 'trip_cancellation_fee';

        // Driver Earnings
    case DRIVER_EARNING = 'driver_earning';
    case DRIVER_TIP = 'driver_tip';
    case DRIVER_BONUS = 'driver_bonus';
    case DRIVER_PENALTY = 'driver_penalty';

        // Platform Fees
    case PLATFORM_FEE = 'platform_fee';
    case SERVICE_FEE = 'service_fee';
    case PROCESSING_FEE = 'processing_fee';

        // Promotional
    case PROMO_CREDIT = 'promo_credit';
    case REFERRAL_BONUS = 'referral_bonus';
    case LOYALTY_REWARD = 'loyalty_reward';

        // System Operations
    case SYSTEM_ADJUSTMENT = 'system_adjustment';
    case DISPUTE_RESOLUTION = 'dispute_resolution';
    case CHARGEBACK = 'chargeback';

    public function label(): string
    {
        return match ($this) {
            // Wallet Operations
            self::DEPOSIT => 'Deposit',
            self::WITHDRAWAL => 'Withdrawal',
            self::TRANSFER => 'Transfer',
            self::BALANCE_ADJUSTMENT => 'Balance Adjustment',

            // Trip Payments
            self::TRIP_PAYMENT => 'Trip Payment',
            self::TRIP_REFUND => 'Trip Refund',
            self::TRIP_FEE => 'Trip Fee',
            self::TRIP_BONUS => 'Trip Bonus',
            self::TRIP_CANCELLATION_FEE => 'Cancellation Fee',

            // Driver Earnings
            self::DRIVER_EARNING => 'Driver Earning',
            self::DRIVER_TIP => 'Driver Tip',
            self::DRIVER_BONUS => 'Driver Bonus',
            self::DRIVER_PENALTY => 'Driver Penalty',

            // Platform Fees
            self::PLATFORM_FEE => 'Platform Fee',
            self::SERVICE_FEE => 'Service Fee',
            self::PROCESSING_FEE => 'Processing Fee',

            // Promotional
            self::PROMO_CREDIT => 'Promo Credit',
            self::REFERRAL_BONUS => 'Referral Bonus',
            self::LOYALTY_REWARD => 'Loyalty Reward',

            // System Operations
            self::SYSTEM_ADJUSTMENT => 'System Adjustment',
            self::DISPUTE_RESOLUTION => 'Dispute Resolution',
            self::CHARGEBACK => 'Chargeback',
        };
    }

    public function color(): string
    {
        return match ($this) {
            // Wallet Operations
            self::DEPOSIT => 'success',
            self::WITHDRAWAL => 'danger',
            self::TRANSFER => 'info',
            self::BALANCE_ADJUSTMENT => 'warning',

            // Trip Payments
            self::TRIP_PAYMENT => 'primary',
            self::TRIP_REFUND => 'warning',
            self::TRIP_FEE => 'gray',
            self::TRIP_BONUS => 'success',
            self::TRIP_CANCELLATION_FEE => 'danger',

            // Driver Earnings
            self::DRIVER_EARNING => 'success',
            self::DRIVER_TIP => 'success',
            self::DRIVER_BONUS => 'success',
            self::DRIVER_PENALTY => 'danger',

            // Platform Fees
            self::PLATFORM_FEE => 'gray',
            self::SERVICE_FEE => 'gray',
            self::PROCESSING_FEE => 'gray',

            // Promotional
            self::PROMO_CREDIT => 'success',
            self::REFERRAL_BONUS => 'success',
            self::LOYALTY_REWARD => 'success',

            // System Operations
            self::SYSTEM_ADJUSTMENT => 'warning',
            self::DISPUTE_RESOLUTION => 'info',
            self::CHARGEBACK => 'danger',
        };
    }

    public function isCredit(): bool
    {
        return in_array($this, [
            self::DEPOSIT,
            self::TRIP_REFUND,
            self::TRIP_BONUS,
            self::DRIVER_EARNING,
            self::DRIVER_TIP,
            self::DRIVER_BONUS,
            self::PROMO_CREDIT,
            self::REFERRAL_BONUS,
            self::LOYALTY_REWARD,
            self::DISPUTE_RESOLUTION,
        ]);
    }

    public function isDebit(): bool
    {
        return in_array($this, [
            self::WITHDRAWAL,
            self::TRIP_PAYMENT,
            self::TRIP_FEE,
            self::TRIP_CANCELLATION_FEE,
            self::DRIVER_PENALTY,
            self::PLATFORM_FEE,
            self::SERVICE_FEE,
            self::PROCESSING_FEE,
            self::CHARGEBACK,
        ]);
    }

    public function isTripRelated(): bool
    {
        return in_array($this, [
            self::TRIP_PAYMENT,
            self::TRIP_REFUND,
            self::TRIP_FEE,
            self::TRIP_BONUS,
            self::TRIP_CANCELLATION_FEE,
        ]);
    }

    public function isDriverRelated(): bool
    {
        return in_array($this, [
            self::DRIVER_EARNING,
            self::DRIVER_TIP,
            self::DRIVER_BONUS,
            self::DRIVER_PENALTY,
        ]);
    }

    public function isPromotional(): bool
    {
        return in_array($this, [
            self::PROMO_CREDIT,
            self::REFERRAL_BONUS,
            self::LOYALTY_REWARD,
        ]);
    }

    public static function options(): array
    {
        return [
            // Wallet Operations
            self::DEPOSIT->value => self::DEPOSIT->label(),
            self::WITHDRAWAL->value => self::WITHDRAWAL->label(),
            self::TRANSFER->value => self::TRANSFER->label(),
            self::BALANCE_ADJUSTMENT->value => self::BALANCE_ADJUSTMENT->label(),

            // Trip Payments
            self::TRIP_PAYMENT->value => self::TRIP_PAYMENT->label(),
            self::TRIP_REFUND->value => self::TRIP_REFUND->label(),
            self::TRIP_FEE->value => self::TRIP_FEE->label(),
            self::TRIP_BONUS->value => self::TRIP_BONUS->label(),
            self::TRIP_CANCELLATION_FEE->value => self::TRIP_CANCELLATION_FEE->label(),

            // Driver Earnings
            self::DRIVER_EARNING->value => self::DRIVER_EARNING->label(),
            self::DRIVER_TIP->value => self::DRIVER_TIP->label(),
            self::DRIVER_BONUS->value => self::DRIVER_BONUS->label(),
            self::DRIVER_PENALTY->value => self::DRIVER_PENALTY->label(),

            // Platform Fees
            self::PLATFORM_FEE->value => self::PLATFORM_FEE->label(),
            self::SERVICE_FEE->value => self::SERVICE_FEE->label(),
            self::PROCESSING_FEE->value => self::PROCESSING_FEE->label(),

            // Promotional
            self::PROMO_CREDIT->value => self::PROMO_CREDIT->label(),
            self::REFERRAL_BONUS->value => self::REFERRAL_BONUS->label(),
            self::LOYALTY_REWARD->value => self::LOYALTY_REWARD->label(),

            // System Operations
            self::SYSTEM_ADJUSTMENT->value => self::SYSTEM_ADJUSTMENT->label(),
            self::DISPUTE_RESOLUTION->value => self::DISPUTE_RESOLUTION->label(),
            self::CHARGEBACK->value => self::CHARGEBACK->label(),
        ];
    }
}
