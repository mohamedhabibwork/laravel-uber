<?php

namespace App\Traits;

use App\Models\Transaction;

trait HasTransactions
{
    /**
     * Get the transactions for this model.
     */
    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    /**
     * Get credit transactions.
     */
    public function creditTransactions()
    {
        return $this->transactions()->whereHas('type', function ($query) {
            $query->where('is_credit', true);
        });
    }

    /**
     * Get debit transactions.
     */
    public function debitTransactions()
    {
        return $this->transactions()->whereHas('type', function ($query) {
            $query->where('is_debit', true);
        });
    }

    /**
     * Get recent transactions.
     */
    public function recentTransactions(int $limit = 10)
    {
        return $this->transactions()
            ->latest('processed_at')
            ->limit($limit);
    }

    /**
     * Get transactions by type.
     */
    public function transactionsByType(string $type)
    {
        return $this->transactions()->where('type', $type);
    }

    /**
     * Get total transaction amount.
     */
    public function getTotalTransactionAmount(): float
    {
        return $this->transactions()->sum('amount');
    }

    /**
     * Get total credit amount.
     */
    public function getTotalCreditAmount(): float
    {
        return $this->creditTransactions()->sum('amount');
    }

    /**
     * Get total debit amount.
     */
    public function getTotalDebitAmount(): float
    {
        return $this->debitTransactions()->sum('amount');
    }
}
