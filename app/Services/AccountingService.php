<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Trip;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountingService
{
    /**
     * Process a trip payment transaction.
     */
    public function processTripPayment(Trip $trip, float $amount, string $currency = 'USD'): Transaction
    {
        return DB::transaction(function () use ($trip, $amount, $currency) {
            // Deduct from passenger wallet
            $passengerTransaction = $this->createTransaction(
                wallet: $trip->passenger->wallet,
                type: TransactionType::TRIP_PAYMENT,
                amount: $amount,
                currency: $currency,
                description: "Payment for trip {$trip->trip_number}",
                metadata: [
                    'trip_id' => $trip->id,
                    'trip_number' => $trip->trip_number,
                    'driver_id' => $trip->driver_id,
                    'vehicle_id' => $trip->vehicle_id,
                ],
                transactionable: $trip
            );

            // Add to driver wallet (earnings)
            $driverEarning = $amount * 0.8; // 80% to driver
            $driverTransaction = $this->createTransaction(
                wallet: $trip->driver->wallet,
                type: TransactionType::DRIVER_EARNING,
                amount: $driverEarning,
                currency: $currency,
                description: "Earning from trip {$trip->trip_number}",
                metadata: [
                    'trip_id' => $trip->id,
                    'trip_number' => $trip->trip_number,
                    'passenger_id' => $trip->passenger_id,
                    'vehicle_id' => $trip->vehicle_id,
                    'commission_rate' => 0.2,
                    'commission_amount' => $amount * 0.2,
                ],
                transactionable: $trip
            );

            // Platform fee transaction
            $platformFee = $amount * 0.2; // 20% platform fee
            $this->createTransaction(
                wallet: $this->getPlatformWallet(),
                type: TransactionType::PLATFORM_FEE,
                amount: $platformFee,
                currency: $currency,
                description: "Platform fee for trip {$trip->trip_number}",
                metadata: [
                    'trip_id' => $trip->id,
                    'trip_number' => $trip->trip_number,
                    'commission_rate' => 0.2,
                ],
                transactionable: $trip
            );

            return $passengerTransaction;
        });
    }

    /**
     * Process a trip refund.
     */
    public function processTripRefund(Trip $trip, float $amount, string $currency = 'USD'): Transaction
    {
        return DB::transaction(function () use ($trip, $amount, $currency) {
            // Refund to passenger wallet
            $passengerTransaction = $this->createTransaction(
                wallet: $trip->passenger->wallet,
                type: TransactionType::TRIP_REFUND,
                amount: $amount,
                currency: $currency,
                description: "Refund for trip {$trip->trip_number}",
                metadata: [
                    'trip_id' => $trip->id,
                    'trip_number' => $trip->trip_number,
                    'refund_reason' => 'trip_cancellation',
                ],
                transactionable: $trip
            );

            // Deduct from driver wallet
            $driverDeduction = $amount * 0.8; // 80% of refund
            $driverTransaction = $this->createTransaction(
                wallet: $trip->driver->wallet,
                type: TransactionType::DRIVER_PENALTY,
                amount: $driverDeduction,
                currency: $currency,
                description: "Deduction for trip refund {$trip->trip_number}",
                metadata: [
                    'trip_id' => $trip->id,
                    'trip_number' => $trip->trip_number,
                    'refund_reason' => 'trip_cancellation',
                ],
                transactionable: $trip
            );

            return $passengerTransaction;
        });
    }

    /**
     * Process a driver tip.
     */
    public function processDriverTip(Trip $trip, float $amount, string $currency = 'USD'): Transaction
    {
        return $this->createTransaction(
            wallet: $trip->driver->wallet,
            type: TransactionType::DRIVER_TIP,
            amount: $amount,
            currency: $currency,
            description: "Tip for trip {$trip->trip_number}",
            metadata: [
                'trip_id' => $trip->id,
                'trip_number' => $trip->trip_number,
                'passenger_id' => $trip->passenger_id,
            ],
            transactionable: $trip
        );
    }

    /**
     * Process a cancellation fee.
     */
    public function processCancellationFee(Trip $trip, float $amount, string $currency = 'USD'): Transaction
    {
        return $this->createTransaction(
            wallet: $trip->passenger->wallet,
            type: TransactionType::TRIP_CANCELLATION_FEE,
            amount: $amount,
            currency: $currency,
            description: "Cancellation fee for trip {$trip->trip_number}",
            metadata: [
                'trip_id' => $trip->id,
                'trip_number' => $trip->trip_number,
                'cancellation_reason' => $trip->cancellation_reason,
            ],
            transactionable: $trip
        );
    }

    /**
     * Process a promotional credit.
     */
    public function processPromoCredit(Wallet $wallet, float $amount, string $promoCode): Transaction
    {
        return $this->createTransaction(
            wallet: $wallet,
            currency: $wallet->currency,
            type: TransactionType::PROMO_CREDIT,
            amount: $amount,
            description: "Promo credit: {$promoCode}",
            metadata: [
                'promo_code' => $promoCode,
                'promo_type' => 'credit',
            ],
            transactionable: $wallet->walletable
        );
    }

    /**
     * Process a referral bonus.
     */
    public function processReferralBonus(Wallet $wallet, float $amount, string $referralCode): Transaction
    {
        return $this->createTransaction(
            wallet: $wallet,
            currency: $wallet->currency,
            type: TransactionType::REFERRAL_BONUS,
            amount: $amount,
            description: "Referral bonus: {$referralCode}",
            metadata: [
                'referral_code' => $referralCode,
                'bonus_type' => 'referral',
            ],
            transactionable: $wallet->walletable
        );
    }

    /**
     * Create a transaction and update wallet balance.
     */
    public function createTransaction(
        Wallet $wallet,
        TransactionType $type,
        float $amount,
        string $currency = 'USD',
        ?string $description = null,
        array $metadata = [],
        $transactionable = null
    ): Transaction {
        return DB::transaction(function () use ($wallet, $type, $amount, $currency, $description, $metadata, $transactionable) {
            $balanceBefore = $wallet->balance;
            $balanceAfter = $type->isCredit() ? $balanceBefore + $amount : $balanceBefore - $amount;

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'transaction_number' => $this->generateTransactionNumber(),
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => $currency,
                'description' => $description,
                'metadata' => $metadata,
                'transactionable_type' => $transactionable ? get_class($transactionable) : null,
                'transactionable_id' => $transactionable?->id ?? null,
                'processed_at' => now(),
            ]);

            // Update wallet balance
            $updateData = [
                'balance' => $balanceAfter,
                'last_transaction_at' => now(),
            ];

            if ($type->isCredit()) {
                $updateData['total_credited'] = $wallet->total_credited + $amount;
            }

            if ($type->isDebit()) {
                $updateData['total_debited'] = $wallet->total_debited + $amount;
            }

            $wallet->update($updateData);

            Log::info("Transaction created", [
                'transaction_id' => $transaction->id,
                'wallet_id' => $wallet->id,
                'type' => $type->value,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
            ]);

            return $transaction;
        });
    }

    /**
     * Get wallet balance summary.
     */
    public function getWalletSummary(Wallet $wallet): array
    {
        $transactions = $wallet->transactions()
            ->where('processed_at', '>=', now()->subDays(30))
            ->select([
                'type',
                DB::raw('SUM(amount) as total_amount'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(CASE WHEN type IN (?, ?) THEN amount ELSE 0 END) as total_credits', [TransactionType::DEPOSIT->value, TransactionType::TRIP_REFUND->value]),
                DB::raw('SUM(CASE WHEN type IN (?, ?) THEN amount ELSE 0 END) as total_debits', [TransactionType::WITHDRAWAL->value, TransactionType::TRIP_PAYMENT->value]),
                DB::raw('SUM(CASE WHEN type IN (?, ?) THEN amount ELSE 0 END) as total_trip_payments', [TransactionType::TRIP_PAYMENT->value, TransactionType::TRIP_REFUND->value]),
                DB::raw('SUM(CASE WHEN type IN (?, ?) THEN amount ELSE 0 END) as total_driver_earnings', [TransactionType::DRIVER_EARNING->value, TransactionType::DRIVER_TIP->value]),
            ])
            ->get();

        return [
            'current_balance' => $wallet->balance,
            'total_credited' => $wallet->total_credited,
            'total_debited' => $wallet->total_debited,
            'net_flow' => $wallet->total_credited - $wallet->total_debited,
            'last_30_days' => [
                'total_transactions' => $transactions->count(),
                'total_credits' => $transactions->where('type', TransactionType::DEPOSIT)->sum('amount'),
                'total_debits' => $transactions->where('type', TransactionType::WITHDRAWAL)->sum('amount'),
                'trip_payments' => $transactions->where('type', TransactionType::TRIP_PAYMENT)->sum('amount'),
                'driver_earnings' => $transactions->where('type', TransactionType::DRIVER_EARNING)->sum('amount'),
            ],
        ];
    }

    /**
     * Generate unique transaction number.
     */
    private function generateTransactionNumber(): string
    {
        do {
            $number = 'TXN-' . mb_strtoupper(uniqid());
        } while (Transaction::where('transaction_number', $number)->exists());

        return $number;
    }

    /**
     * Get platform wallet (system wallet).
     */
    private function getPlatformWallet(): Wallet
    {
        return Wallet::firstOrCreate(
            [
                'walletable_type' => 'App\Models\System',
                'walletable_id' => 1,
            ],
            [
                'currency' => 'USD',
                'balance' => 0,
                'total_credited' => 0,
                'total_debited' => 0,
                'is_active' => true,
            ]
        );
    }
}
