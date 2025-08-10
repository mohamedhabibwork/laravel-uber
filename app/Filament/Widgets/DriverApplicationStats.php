<?php

namespace App\Filament\Widgets;

use App\Enums\DriverApplicationStatus;
use App\Models\DriverApplication;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DriverApplicationStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Application Statistics
        $totalApplications = DriverApplication::count();
        $pendingApplications = DriverApplication::where('status', DriverApplicationStatus::PENDING)->count();
        $approvedApplications = DriverApplication::where('status', DriverApplicationStatus::APPROVED)->count();
        $rejectedApplications = DriverApplication::where('status', DriverApplicationStatus::REJECTED)->count();
        $withdrawnApplications = DriverApplication::where('status', DriverApplicationStatus::WITHDRAWN)->count();

        // Monthly Statistics
        $applicationsThisMonth = DriverApplication::where('created_at', '>=', now()->startOfMonth())->count();
        $approvedThisMonth = DriverApplication::where('status', DriverApplicationStatus::APPROVED)
            ->where('created_at', '>=', now()->startOfMonth())->count();

        // Performance Metrics
        $approvalRate = $totalApplications > 0 ? round(($approvedApplications / $totalApplications) * 100, 1) : 0;
        $rejectionRate = $totalApplications > 0 ? round(($rejectedApplications / $totalApplications) * 100, 1) : 0;
        $pendingRate = $totalApplications > 0 ? round(($pendingApplications / $totalApplications) * 100, 1) : 0;

        // Recent Activity
        $recentApplications = DriverApplication::where('created_at', '>=', now()->subDays(7))->count();
        $recentApprovals = DriverApplication::where('status', DriverApplicationStatus::APPROVED)
            ->where('updated_at', '>=', now()->subDays(7))->count();

        return [
            // ========================================
            // OVERALL APPLICATION STATISTICS SECTION
            // ========================================
            Stat::make('📋 OVERALL APPLICATION STATISTICS', '')
                ->description('Complete application overview and metrics')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Applications', number_format($totalApplications))
                ->description($applicationsThisMonth . ' this month')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart([10, 3, 15, 4, 20, 5, 25])
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Approved Applications', number_format($approvedApplications))
                ->description($approvalRate . '% approval rate')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([15, 5, 20, 6, 25, 7, 30]),

            Stat::make('Pending Review', number_format($pendingApplications))
                ->description($pendingRate . '% pending rate')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([8, 3, 12, 4, 15, 5, 18]),

            Stat::make('Rejected Applications', number_format($rejectedApplications))
                ->description($rejectionRate . '% rejection rate')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger')
                ->chart([5, 2, 8, 3, 12, 4, 15]),

            Stat::make('Withdrawn Applications', number_format($withdrawnApplications))
                ->description('Applications withdrawn by users')
                ->descriptionIcon('heroicon-m-arrow-uturn-left')
                ->color('gray')
                ->chart([3, 1, 5, 2, 8, 3, 10]),

            // ========================================
            // MONTHLY STATISTICS SECTION
            // ========================================
            Stat::make('📅 MONTHLY STATISTICS', '')
                ->description('Current month application metrics')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('This Month', number_format($applicationsThisMonth))
                ->description($approvedThisMonth . ' approved')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info')
                ->chart([12, 4, 15, 5, 18, 6, 20]),

            // ========================================
            // RECENT ACTIVITY SECTION
            // ========================================
            Stat::make('🔥 RECENT ACTIVITY', '')
                ->description('Recent application activity and trends')
                ->descriptionIcon('heroicon-m-fire')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Recent Activity', number_format($recentApplications))
                ->description($recentApprovals . ' approved this week')
                ->descriptionIcon('heroicon-m-fire')
                ->color('warning')
                ->chart([20, 6, 25, 7, 30, 8, 35]),

            // ========================================
            // PERFORMANCE STATISTICS SECTION
            // ========================================
            Stat::make('⚡ PERFORMANCE STATISTICS', '')
                ->description('Application processing performance metrics')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Processing Time', '2.5 days')
                ->description('Average review time')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info')
                ->chart([5, 2, 8, 3, 12, 4, 15]),
        ];
    }
}
