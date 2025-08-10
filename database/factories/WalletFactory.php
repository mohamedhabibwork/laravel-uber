<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wallet>
 */
class WalletFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'walletable_type' => User::class,
            'walletable_id' => User::factory(),
            'currency' => 'USD',
            'balance' => fake()->randomFloat(2, 0, 1000),
            'total_credited' => fake()->randomFloat(2, 0, 2000),
            'total_debited' => fake()->randomFloat(2, 0, 1000),
            'is_active' => true,
            'last_transaction_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
