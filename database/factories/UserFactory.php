<?php

namespace Database\Factories;

use App\Enums\LoginType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->e164PhoneNumber(),
            'pin_code' => fake()->numerify('######'),
            'login_type' => fake()->randomElement([LoginType::PASSENGER, LoginType::DRIVER, LoginType::ADMIN]),
            'is_active' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'referral_code' => mb_strtoupper('REF-' . fake()->unique()->regexify('[A-Z0-9]{8}')),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function configure()
    {
        return $this->afterCreating(function (User $user) {
            if (!$user->wallet) {
                $user->wallet()->create([
                    'currency' => 'USD',
                    'balance' => fake()->randomFloat(2, 0, 1000),
                ]);
            }
        });
    }
}
