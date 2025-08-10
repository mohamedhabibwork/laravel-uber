<?php

namespace App\Traits;

use App\Models\Wallet;

trait HasWallet
{
    /**
     * Get the wallet for this model.
     */
    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    /**
     * Get the wallets for this model.
     */
    public function wallets()
    {
        return $this->morphMany(Wallet::class, 'walletable');
    }
    /**
     * Get the transactions for this model through wallet.
     */
    public function transactions()
    {
        return $this->hasManyThrough(
            \App\Models\Transaction::class,
            Wallet::class,
            'walletable_id',
            'wallet_id'
        )->where('walletable_type', static::class);
    }

    /**
     * Check if the model has a wallet.
     */
    public function hasWallet(): bool
    {
        return $this->wallet()->exists();
    }

    /**
     * Get the wallet balance.
     */
    public function getWalletBalance(): float
    {
        return $this->wallet?->balance ?? 0.0;
    }

    /**
     * Get formatted wallet balance.
     */
    public function getFormattedWalletBalance(): string
    {
        $wallet = $this->wallet;
        if (!$wallet) {
            return '0.00 USD';
        }
        return $wallet->formatted_balance;
    }

    /**
     * Create wallet if it doesn't exist.
     */
    public function createWalletIfNotExists(string $currency = 'USD', float $balance = 0.0): Wallet
    {
        if (!$this->hasWallet()) {
            return $this->wallet()->create([
                'currency' => $currency,
                'balance' => $balance,
            ]);
        }
        return $this->wallet;
    }
}
