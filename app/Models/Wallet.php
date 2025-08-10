<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'walletable_type',
        'walletable_id',
        'currency',
        'balance',
        'total_credited',
        'total_debited',
        'is_active',
        'last_transaction_at',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'total_credited' => 'decimal:2',
            'total_debited' => 'decimal:2',
            'is_active' => 'boolean',
            'last_transaction_at' => 'datetime',
        ];
    }

    /**
     * Get the parent walletable model.
     */
    public function walletable()
    {
        return $this->morphTo();
    }

    /**
     * Get the transactions for this wallet.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Check if wallet has sufficient balance.
     */
    public function hasSufficientBalance(float $amount): bool
    {
        return $this->balance >= $amount;
    }

    /**
     * Get formatted balance.
     */
    public function getFormattedBalanceAttribute(): string
    {
        return number_format($this->balance, 2) . ' ' . $this->currency;
    }

    /**
     * Get wallet holder name.
     */
    public function getHolderNameAttribute(): string
    {
        return $this->walletable->name ?? 'Unknown';
    }
}
