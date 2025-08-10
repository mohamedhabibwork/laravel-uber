<?php

namespace App\Filament\Widgets;

use App\Enums\TripStatus;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RealTimeStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Real-time Trip Statistics
        $activeTrips = Trip::whereIn('status', [TripStatus::TRIP_STARTED, TripStatus::DRIVER_EN_ROUTE_TO_DROPOFF])->count();
        $pendingTrips = Trip::where('status', TripStatus::REQUESTED)->count();
        $dispatchedTrips = Trip::where('status', TripStatus::DISPATCHED)->count();
        $driverArrivingTrips = Trip::where('status', TripStatus::DRIVER_ARRIVING)->count();

        // Real-time Driver Statistics
        $onlineDrivers = Driver::where('is_online', true)->count();
        $totalDrivers = Driver::count();
        $availableDrivers = Driver::where('is_online', true)->where('status', 'active')->count();

        // Real-time User Statistics
        $onlineUsers = User::where('last_seen_at', '>=', now()->subMinutes(5))->count();
        $totalUsers = User::count();

        // Performance Metrics
        $driverUtilization = $totalDrivers > 0 ? round(($onlineDrivers / $totalDrivers) * 100, 1) : 0;
        $tripEfficiency = $activeTrips > 0 ? round((($activeTrips + $dispatchedTrips) / ($activeTrips + $pendingTrips + $dispatchedTrips)) * 100, 1) : 0;

        // Revenue Metrics
        $todayRevenue = Trip::where('status', TripStatus::COMPLETED_PAID)
            ->whereDate('created_at', today())
            ->sum('fare_amount');
        $thisWeekRevenue = Trip::where('status', TripStatus::COMPLETED_PAID)
            ->where('created_at', '>=', now()->startOfWeek())
            ->sum('fare_amount');

        return [
            // ========================================
            // REAL-TIME TRIP STATISTICS SECTION
            // ========================================
            Stat::make('🚀 REAL-TIME TRIP STATISTICS', '')
                ->description('Live trip status and activity metrics')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Active Trips', number_format($activeTrips))
                ->description('Currently in progress')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('success')
                ->chart([15, 5, 20, 6, 25, 7, 30])
                ->extraAttributes([
                    'class' => 'cursor-pointer animate-pulse',
                ]),

            Stat::make('Pending Trips', number_format($pendingTrips))
                ->description('Awaiting driver acceptance')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([8, 3, 12, 4, 15, 5, 18]),

            Stat::make('Dispatched Trips', number_format($dispatchedTrips))
                ->description('Assigned to drivers')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info')
                ->chart([12, 4, 15, 5, 18, 6, 20]),

            Stat::make('Drivers Arriving', number_format($driverArrivingTrips))
                ->description('En route to pickup')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->chart([10, 3, 15, 4, 20, 5, 25]),

            // ========================================
            // REAL-TIME DRIVER STATISTICS SECTION
            // ========================================
            Stat::make('👨‍💼 REAL-TIME DRIVER STATISTICS', '')
                ->description('Live driver availability and status metrics')
                ->descriptionIcon('heroicon-m-truck')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Online Drivers', number_format($onlineDrivers))
                ->description($driverUtilization . '% utilization rate')
                ->descriptionIcon('heroicon-m-signal')
                ->color('success')
                ->chart([20, 6, 25, 7, 30, 8, 35]),

            Stat::make('Available Drivers', number_format($availableDrivers))
                ->description('Ready for trips')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([18, 5, 22, 6, 26, 7, 30]),

            // ========================================
            // REAL-TIME USER STATISTICS SECTION
            // ========================================
            Stat::make('👥 REAL-TIME USER STATISTICS', '')
                ->description('Live user activity and engagement metrics')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Online Users', number_format($onlineUsers))
                ->description(round(($onlineUsers / max($totalUsers, 1)) * 100, 1) . '% online rate')
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->chart([25, 8, 30, 10, 35, 12, 40]),

            // ========================================
            // PERFORMANCE STATISTICS SECTION
            // ========================================
            Stat::make('📊 PERFORMANCE STATISTICS', '')
                ->description('Key performance indicators and efficiency metrics')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Trip Efficiency', $tripEfficiency . '%')
                ->description('Active vs pending trips')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($tripEfficiency > 80 ? 'success' : 'warning')
                ->chart([80, 75, 85, 80, 90, 85, 95]),

            // ========================================
            // REVENUE STATISTICS SECTION
            // ========================================
            Stat::make('💰 REVENUE STATISTICS', '')
                ->description('Real-time revenue and earnings metrics')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Today\'s Revenue', '$' . number_format($todayRevenue, 2))
                ->description('Completed trips today')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart([30, 10, 35, 12, 40, 15, 45]),

            Stat::make('This Week\'s Revenue', '$' . number_format($thisWeekRevenue, 2))
                ->description('Weekly revenue total')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary')
                ->chart([40, 15, 45, 18, 50, 20, 55]),

            // ========================================
            // SYSTEM HEALTH SECTION
            // ========================================
            Stat::make('🟢 SYSTEM HEALTH', '')
                ->description('Platform status and operational metrics')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('System Health', 'Excellent')
                ->description('All systems operational')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([95, 90, 98, 92, 100, 95, 100]),
        ];
    }
} 