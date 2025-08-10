<?php

namespace App\Filament\Widgets;

use App\Enums\TripStatus;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // User Statistics
        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $usersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();

        // Driver Statistics
        $totalDrivers = Driver::count();
        $activeDrivers = Driver::where('is_online', true)->count();
        $driversThisMonth = Driver::where('created_at', '>=', now()->startOfMonth())->count();

        // Vehicle Statistics
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('is_available', true)->count();

        // Trip Statistics
        $totalTrips = Trip::count();
        $completedTrips = Trip::where('status', TripStatus::COMPLETED_PAID)->count();
        $pendingTrips = Trip::where('status', TripStatus::REQUESTED)->count();
        $activeTrips = Trip::whereIn('status', [TripStatus::TRIP_STARTED, TripStatus::DRIVER_EN_ROUTE_TO_DROPOFF])->count();
        $cancelledTrips = Trip::whereIn('status', [TripStatus::RIDER_CANCELED, TripStatus::DRIVER_CANCELED, TripStatus::SYSTEM_CANCELLED])->count();

        // Financial Statistics
        $totalEarnings = Trip::where('status', TripStatus::COMPLETED_PAID)->sum('fare_amount');
        $platformRevenue = Trip::where('status', TripStatus::COMPLETED_PAID)->sum('platform_fee');
        $averageTripFare = Trip::where('status', TripStatus::COMPLETED_PAID)->avg('fare_amount') ?? 0;

        // Performance Metrics
        $completionRate = $totalTrips > 0 ? round(($completedTrips / $totalTrips) * 100, 1) : 0;
        $cancellationRate = $totalTrips > 0 ? round(($cancelledTrips / $totalTrips) * 100, 1) : 0;

        return [
            // ========================================
            // USER STATISTICS SECTION
            // ========================================
            Stat::make('👥 USER STATISTICS', '')
                ->description('User registration and engagement metrics')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Users', number_format($totalUsers))
                ->description($usersThisMonth . ' new this month')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Verified Users', number_format($verifiedUsers))
                ->description(round(($verifiedUsers / max($totalUsers, 1)) * 100, 1) . '% verification rate')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([10, 3, 15, 4, 17, 5, 20]),

            // ========================================
            // DRIVER STATISTICS SECTION
            // ========================================
            Stat::make('🚗 DRIVER STATISTICS', '')
                ->description('Driver registration and availability metrics')
                ->descriptionIcon('heroicon-m-truck')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Drivers', number_format($totalDrivers))
                ->description($driversThisMonth . ' new this month')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info')
                ->chart([5, 2, 8, 3, 12, 4, 15]),

            Stat::make('Active Drivers', number_format($activeDrivers))
                ->description(round(($activeDrivers / max($totalDrivers, 1)) * 100, 1) . '% online rate')
                ->descriptionIcon('heroicon-m-signal')
                ->color('success')
                ->chart([12, 4, 15, 5, 18, 6, 20]),

            // ========================================
            // VEHICLE STATISTICS SECTION
            // ========================================
            Stat::make('🚙 VEHICLE STATISTICS', '')
                ->description('Vehicle registration and availability metrics')
                ->descriptionIcon('heroicon-o-truck')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Vehicles', number_format($totalVehicles))
                ->description($availableVehicles . ' available')
                ->descriptionIcon('heroicon-o-truck')
                ->color('warning')
                ->chart([8, 3, 12, 4, 15, 5, 18]),

            // ========================================
            // TRIP STATISTICS SECTION
            // ========================================
            Stat::make('🗺️ TRIP STATISTICS', '')
                ->description('Trip volume and performance metrics')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Trips', number_format($totalTrips))
                ->description($activeTrips . ' currently active')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('primary')
                ->chart([15, 5, 20, 6, 25, 7, 30]),

            Stat::make('Completed Trips', number_format($completedTrips))
                ->description($completionRate . '% completion rate')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([20, 6, 25, 7, 30, 8, 35]),

            Stat::make('Pending Trips', number_format($pendingTrips))
                ->description('Awaiting driver acceptance')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([5, 2, 8, 3, 12, 4, 15]),

            // ========================================
            // FINANCIAL STATISTICS SECTION
            // ========================================
            Stat::make('💰 FINANCIAL STATISTICS', '')
                ->description('Revenue and earnings metrics')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Total Revenue', '$' . number_format($totalEarnings, 2))
                ->description('$' . number_format($averageTripFare, 2) . ' average fare')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart([25, 8, 30, 10, 35, 12, 40]),

            Stat::make('Platform Revenue', '$' . number_format($platformRevenue, 2))
                ->description(round(($platformRevenue / max($totalEarnings, 1)) * 100, 1) . '% commission rate')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('danger')
                ->chart([10, 3, 15, 5, 20, 7, 25]),

            // ========================================
            // PERFORMANCE STATISTICS SECTION
            // ========================================
            Stat::make('📊 PERFORMANCE STATISTICS', '')
                ->description('Key performance indicators and metrics')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray')
                ->chart([])
                ->extraAttributes([
                    'class' => 'col-span-full text-center font-bold text-lg bg-gray-50 border-2 border-gray-200',
                ]),

            Stat::make('Cancellation Rate', $cancellationRate . '%')
                ->description($cancelledTrips . ' cancelled trips')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($cancellationRate > 10 ? 'danger' : 'warning')
                ->chart([2, 1, 3, 2, 4, 3, 5]),
        ];
    }
}
