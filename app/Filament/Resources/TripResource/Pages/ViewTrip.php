<?php

namespace App\Filament\Resources\TripResource\Pages;

use App\Enums\TripStatus;
use App\Filament\Resources\TripResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Infolist;

class ViewTrip extends ViewRecord
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Trip Information')
                    ->schema([
                        TextEntry::make('id')
                            ->label('Trip ID'),
                        TextEntry::make('passenger.name')
                            ->label('Passenger'),
                        TextEntry::make('driver.user.name')
                            ->label('Driver'),
                        TextEntry::make('vehicle.model')
                            ->label('Vehicle'),
                        TextEntry::make('pickup_location')
                            ->label('Pickup Location'),
                        TextEntry::make('dropoff_location')
                            ->label('Dropoff Location'),
                        TextEntry::make('pickup_time')
                            ->label('Pickup Time')
                            ->dateTime(),
                        TextEntry::make('dropoff_time')
                            ->label('Dropoff Time')
                            ->dateTime(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(TripStatus $state): string => $state->color()),
                    ])->columns(2),

                Section::make('Financial Information')
                    ->schema([
                        TextEntry::make('fare_amount')
                            ->label('Fare Amount')
                            ->money('USD'),
                        TextEntry::make('distance')
                            ->label('Distance')
                            ->suffix(' km'),
                        TextEntry::make('duration')
                            ->label('Duration')
                            ->suffix(' minutes'),
                        TextEntry::make('payment_method')
                            ->label('Payment Method'),
                        TextEntry::make('payment_status')
                            ->label('Payment Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pending' => 'warning',
                                'paid' => 'success',
                                'failed' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('total_transactions')
                            ->label('Total Transactions')
                            ->formatStateUsing(fn($record) => $record->transactions()->count()),
                        TextEntry::make('total_transaction_amount')
                            ->label('Transaction Amount')
                            ->formatStateUsing(fn($record) => '$' . number_format($record->transactions()->sum('amount'), 2)),
                    ])->columns(3),

                Section::make('Reviews & Ratings')
                    ->schema([
                        TextEntry::make('average_rating')
                            ->label('Average Rating')
                            ->suffix('/ 5.0')
                            ->formatStateUsing(fn($record) => number_format($record->averageRating(), 1)),
                        TextEntry::make('total_reviews')
                            ->label('Total Reviews')
                            ->formatStateUsing(fn($record) => $record->totalReviews()),
                        TextEntry::make('total_pending_reviews')
                            ->label('Pending Reviews')
                            ->formatStateUsing(fn($record) => $record->totalPendingReviews()),
                    ])->columns(3),

                Section::make('Cancellation Information')
                    ->schema([
                        TextEntry::make('cancellation_reason')
                            ->label('Cancellation Reason'),
                        TextEntry::make('cancelled_by')
                            ->label('Cancelled By'),
                        TextEntry::make('cancelled_at')
                            ->label('Cancelled At')
                            ->dateTime(),
                    ])->columns(3),

                Section::make('Timeline')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                    ])->columns(2),
            ]);
    }
}
