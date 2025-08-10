<?php

namespace App\Filament\Widgets;

use App\Models\Trip;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class TripsChart extends ChartWidget
{
    protected static ?string $heading = 'Trips Over Time';

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(function ($day) {
            $date = Carbon::now()->subDays($day);
            return [
                'date' => $date->format('M d'),
                'trips' => Trip::whereDate('requested_at', $date)->count(),
                'completed' => Trip::whereDate('requested_at', $date)
                    ->where('status', 'completed')
                    ->count(),
            ];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Total Trips',
                    'data' => $days->pluck('trips')->toArray(),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => '#3b82f6',
                ],
                [
                    'label' => 'Completed Trips',
                    'data' => $days->pluck('completed')->toArray(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => '#10b981',
                ],
            ],
            'labels' => $days->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
