<?php

namespace App\Filament\Widgets;

use App\Models\Trip;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestTrips extends BaseWidget
{
    protected static ?string $heading = 'Latest Trips';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Trip::query()
                    ->with(['passenger', 'driver.user', 'vehicle'])
                    ->latest('requested_at')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('trip_number')
                    ->label('Trip #')
                    ->searchable(),
                Tables\Columns\TextColumn::make('passenger.name')
                    ->label('Passenger')
                    ->searchable(),
                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Driver')
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle.license_plate')
                    ->label('Vehicle'),
                Tables\Columns\TextColumn::make('status')
                    ->colors([
                        'warning' => 'requested',
                        'info' => 'accepted',
                        'primary' => 'in_progress',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),
                Tables\Columns\TextColumn::make('fare')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('requested_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn(Trip $record): string => route('filament.dashboard.resources.trips.edit', $record))
                    ->icon('heroicon-m-eye')
                    ->label('View'),
            ]);
    }
}
