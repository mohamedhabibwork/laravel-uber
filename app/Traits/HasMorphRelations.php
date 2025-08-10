<?php

namespace App\Traits;

use App\Models\Transaction;
use App\Models\Wallet;

trait HasMorphRelations
{
    use HasWallet, HasTransactions;

    /**
     * Get all transactions for this model.
     */
    public function allTransactions()
    {
        return $this->transactions()->union(
            $this->hasManyThrough(
                Transaction::class,
                Wallet::class,
                'walletable_id',
                'wallet_id'
            )->where('walletable_type', static::class)
        );
    }

    /**
     * Get recent activity for this model.
     */
    public function recentActivity(int $limit = 10)
    {
        return $this->allTransactions()
            ->latest('processed_at')
            ->limit($limit);
    }

    /**
     * Get financial summary for this model.
     */
    public function getFinancialSummary(): array
    {
        $wallet = $this->wallet;

        return [
            'balance' => $wallet?->balance ?? 0.0,
            'total_credited' => $wallet?->total_credited ?? 0.0,
            'total_debited' => $wallet?->total_debited ?? 0.0,
            'total_transactions' => $this->transactions()->count(),
            'recent_transactions' => $this->recentTransactions(5)->get(),
        ];
    }

    /**
     * Check if model has any financial activity.
     */
    public function hasFinancialActivity(): bool
    {
        return $this->transactions()->exists() || $this->hasWallet();
    }

    /**
     * Get formatted financial summary.
     */
    public function getFormattedFinancialSummary(): array
    {
        $summary = $this->getFinancialSummary();

        return [
            'balance' => '$' . number_format($summary['balance'], 2),
            'total_credited' => '$' . number_format($summary['total_credited'], 2),
            'total_debited' => '$' . number_format($summary['total_debited'], 2),
            'total_transactions' => number_format($summary['total_transactions']),
        ];
    }
}
