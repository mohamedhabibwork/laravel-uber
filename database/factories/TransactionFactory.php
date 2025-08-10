<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 10, 100);
        $balanceBefore = fake()->randomFloat(2, 0, 1000);
        $balanceAfter = $balanceBefore + $amount;

        return [
            'wallet_id' => Wallet::factory(),
            'transaction_number' => fake()->unique()->regexify('TXN-[A-Z0-9]{10}'),
            'type' => TransactionType::DEPOSIT,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'currency' => 'USD',
            'description' => fake()->sentence(),
            'metadata' => [
                'source' => 'factory',
                'created_at' => now()->toISOString(),
            ],
            'transactionable_type' => null,
            'transactionable_id' => null,
            'processed_at' => now(),
        ];
    }

    /**
     * Indicate that the transaction is a withdrawal.
     */
    public function withdrawal(): static
    {
        $amount = fake()->randomFloat(2, 10, 100);
        $balanceBefore = fake()->randomFloat(2, 100, 1000);
        $balanceAfter = $balanceBefore - $amount;

        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::WITHDRAWAL,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
        ]);
    }

    /**
     * Indicate that the transaction is a payment.
     */
    public function payment(): static
    {
        $amount = fake()->randomFloat(2, 10, 50);
        $balanceBefore = fake()->randomFloat(2, 50, 200);
        $balanceAfter = $balanceBefore - $amount;

        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::PAYMENT,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
        ]);
    }
}
