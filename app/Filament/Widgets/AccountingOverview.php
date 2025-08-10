<?php

namespace App\Filament\Widgets;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\Wallet;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AccountingOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Wallet Statistics
        $totalWallets = Wallet::count();
        $activeWallets = Wallet::where('balance', '>', 0)->count();
        $walletsThisMonth = Wallet::where('created_at', '>=', now()->startOfMonth())->count();

        // Transaction Statistics
        $totalTransactions = Transaction::count();
        $transactionsThisMonth = Transaction::where('created_at', '>=', now()->startOfMonth())->count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $completedTransactions = Transaction::where('status', 'completed')->count();

        // Balance Statistics
        $totalBalance = Wallet::sum('balance');
        $totalCredited = Wallet::sum('total_credited');
        $totalDebited = Wallet::sum('total_debited');
        $averageBalance = Wallet::avg('balance') ?? 0;

        // Transaction Type Statistics
        $tripPayments = Transaction::where('type', TransactionType::TRIP_PAYMENT)->sum('amount');
        $driverEarnings = Transaction::where('type', TransactionType::DRIVER_EARNING)->sum('amount');
        $platformFees = Transaction::where('type', TransactionType::PLATFORM_FEE)->sum('amount');
        $deposits = Transaction::where('type', TransactionType::DEPOSIT)->sum('amount');
        $withdrawals = Transaction::where('type', TransactionType::WITHDRAWAL)->sum('amount');

        // Performance Metrics
        $successRate = $totalTransactions > 0 ? round(($completedTransactions / $totalTransactions) * 100, 1) : 0;
        $averageTransactionAmount = $totalTransactions > 0 ? $totalCredited / $totalTransactions : 0;

        return [
            // ========================================
            // WALLET STATISTICS SECTION
            // ========================================
            Stat::make('💳 WALLET STATISTICS', '')
                ->description('Wallet account and balance metrics')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Wallets', number_format($totalWallets))
                ->description($walletsThisMonth . ' new this month')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('primary')
                ->chart([10, 3, 15, 4, 20, 5, 25])
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Active Wallets', number_format($activeWallets))
                ->description(round(($activeWallets / max($totalWallets, 1)) * 100, 1) . '% active rate')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([15, 5, 20, 6, 25, 7, 30]),

            // ========================================
            // TRANSACTION STATISTICS SECTION
            // ========================================
            Stat::make('💸 TRANSACTION STATISTICS', '')
                ->description('Transaction volume and processing metrics')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Transactions', number_format($totalTransactions))
                ->description($transactionsThisMonth . ' this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('info')
                ->chart([20, 6, 25, 7, 30, 8, 35]),

            Stat::make('Completed Transactions', number_format($completedTransactions))
                ->description($successRate . '% success rate')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([25, 8, 30, 10, 35, 12, 40]),

            Stat::make('Pending Transactions', number_format($pendingTransactions))
                ->description('Awaiting processing')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([5, 2, 8, 3, 12, 4, 15]),

            // ========================================
            // BALANCE STATISTICS SECTION
            // ========================================
            Stat::make('💰 BALANCE STATISTICS', '')
                ->description('Wallet balance and flow metrics')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Balance', '$' . number_format($totalBalance, 2))
                ->description('$' . number_format($averageBalance, 2) . ' average balance')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([30, 10, 35, 12, 40, 15, 45]),

            Stat::make('Total Credited', '$' . number_format($totalCredited, 2))
                ->description('Money added to wallets')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([25, 8, 30, 10, 35, 12, 40]),

            Stat::make('Total Debited', '$' . number_format($totalDebited, 2))
                ->description('Money withdrawn from wallets')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart([15, 5, 20, 6, 25, 7, 30]),

            // ========================================
            // TRANSACTION TYPE STATISTICS SECTION
            // ========================================
            Stat::make('📊 TRANSACTION TYPE STATISTICS', '')
                ->description('Breakdown by transaction type')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Trip Payments', '$' . number_format($tripPayments, 2))
                ->description('Total trip payments processed')
                ->descriptionIcon('heroicon-o-truck')
                ->color('primary')
                ->chart([20, 6, 25, 7, 30, 8, 35]),

            Stat::make('Driver Earnings', '$' . number_format($driverEarnings, 2))
                ->description('Total driver earnings')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([25, 8, 30, 10, 35, 12, 40]),

            Stat::make('Platform Fees', '$' . number_format($platformFees, 2))
                ->description('Total platform revenue')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('warning')
                ->chart([10, 3, 15, 5, 20, 7, 25]),

            Stat::make('Deposits', '$' . number_format($deposits, 2))
                ->description('Total deposits made')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('success')
                ->chart([15, 5, 20, 6, 25, 7, 30]),

            Stat::make('Withdrawals', '$' . number_format($withdrawals, 2))
                ->description('Total withdrawals made')
                ->descriptionIcon('heroicon-m-arrow-up-tray')
                ->color('danger')
                ->chart([10, 3, 15, 4, 20, 5, 25]),

            // ========================================
            // PERFORMANCE STATISTICS SECTION
            // ========================================
            Stat::make('📈 PERFORMANCE STATISTICS', '')
                ->description('Key performance indicators')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Avg Transaction', '$' . number_format($averageTransactionAmount, 2))
                ->description('Average transaction amount')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('info')
                ->chart([8, 3, 12, 4, 15, 5, 18]),
        ];
    }
}
