<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Enums\TripStatus;
use App\Enums\LoginType;
use App\Models\Trip;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Driver;
use App\Models\Wallet;
use App\Services\AccountingService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountingSeeder extends Seeder
{
    public function run(): void
    {
        $accountingService = new AccountingService();

        // Get existing users and drivers
        $passengers = User::where('login_type', LoginType::PASSENGER->value)->cursor();
        $drivers = Driver::with('user')->cursor();

        // Create sample transactions for each user
        foreach ($passengers as $passenger) {
            // Ensure wallet exists
            $wallet = $passenger->wallet;
            if (!$wallet) {
                $wallet = $passenger->wallet()->create([
                    'currency' => 'USD',
                    'balance' => 0,
                ]);
            }

            // Initial deposit
            $accountingService->createTransaction(
                wallet: $wallet,
                type: TransactionType::DEPOSIT,
                amount: fake()->randomFloat(2, 50, 200),
                description: 'Initial wallet deposit',
                transactionable: $passenger
            );

            // Promo credit
            if (fake()->boolean(30)) {
                $accountingService->processPromoCredit(
                    wallet: $wallet,
                    amount: fake()->randomFloat(2, 5, 20),
                    promoCode: fake()->unique()->regexify('WELCOME-[A-Z0-9]{3}')
                );
            }

            // Referral bonus
            if (fake()->boolean(20)) {
                $accountingService->processReferralBonus(
                    wallet: $wallet,
                    amount: fake()->randomFloat(2, 10, 25),
                    referralCode: fake()->unique()->regexify('REF-[A-Z0-9]{4}')
                );
            }
        }

        // Create sample transactions for each driver
        foreach ($drivers as $driver) {
            // Ensure wallet exists
            $wallet = $driver->wallet;
            if (!$wallet) {
                $wallet = $driver->wallet()->create([
                    'currency' => 'USD',
                    'balance' => 0,
                ]);
            }

            // Initial deposit
            $accountingService->createTransaction(
                wallet: $wallet,
                type: TransactionType::DEPOSIT,
                amount: fake()->randomFloat(2, 100, 500),
                description: 'Initial driver wallet deposit',
                transactionable: $driver
            );

            // Driver bonus
            if (fake()->boolean(40)) {
                $accountingService->createTransaction(
                    wallet: $wallet,
                    type: TransactionType::DRIVER_BONUS,
                    amount: fake()->randomFloat(2, 20, 100),
                    description: 'Performance bonus',
                    transactionable: $driver
                );
            }
        }

        // Process trip payments for completed trips
        $completedTrips = Trip::whereIn('status', [TripStatus::COMPLETED->value, TripStatus::COMPLETED_PAID->value])->cursor();

        foreach ($completedTrips as $trip) {
            // Process trip payment
            $accountingService->processTripPayment($trip, $trip->fare);

            // Add tips for some trips
            if (fake()->boolean(25)) {
                $accountingService->processDriverTip(
                    trip: $trip,
                    amount: fake()->randomFloat(2, 2, 10),
                    currency: 'USD'
                );
            }
        }

        // Process some refunds
        $cancelledTrips = Trip::whereIn('status', [TripStatus::RIDER_CANCELED->value, TripStatus::DRIVER_CANCELED->value])->take(3)->cursor();

        foreach ($cancelledTrips as $trip) {
            if ($trip->fare) {
                $accountingService->processTripRefund($trip, $trip->fare * 0.8); // 80% refund
            }
        }

        // Create some withdrawal transactions
        foreach ($drivers as $driver) {
            $wallet = $driver->wallet;
            if ($wallet && fake()->boolean(30)) {
                $accountingService->createTransaction(
                    wallet: $wallet,
                    type: TransactionType::WITHDRAWAL,
                    amount: fake()->randomFloat(2, 50, 200),
                    description: 'Driver withdrawal',
                    transactionable: $driver
                );
            }
        }

        // Create some system adjustments
        foreach ($passengers->take(2) as $passenger) {
            $wallet = $passenger->wallet;
            if ($wallet) {
                $accountingService->createTransaction(
                    wallet: $wallet,
                    type: TransactionType::SYSTEM_ADJUSTMENT,
                    amount: fake()->randomFloat(2, -10, 10),
                    description: 'System balance adjustment',
                    transactionable: $passenger
                );
            }
        }

        // Create loyalty rewards
        foreach ($passengers->take(3) as $passenger) {
            $wallet = $passenger->wallet;
            if ($wallet) {
                $accountingService->createTransaction(
                    wallet: $wallet,
                    type: TransactionType::LOYALTY_REWARD,
                    amount: fake()->randomFloat(2, 5, 15),
                    description: 'Loyalty program reward',
                    transactionable: $passenger
                );
            }
        }

        $this->command->info('Accounting system seeded successfully!');
        $this->command->info('Created various transaction types including deposits, payments, refunds, tips, and bonuses.');
    }
}
