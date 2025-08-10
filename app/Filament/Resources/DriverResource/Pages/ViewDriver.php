<?php

namespace App\Filament\Resources\DriverResource\Pages;

use App\Filament\Resources\DriverResource;
use App\Enums\DriverStatus;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Infolist;

class ViewDriver extends ViewRecord
{
    protected static string $resource = DriverResource::class;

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
                Section::make('Driver Information')
                    ->schema([
                        ImageEntry::make('user.avatar')
                            ->label('Profile Photo')
                            ->circular()
                            ->size(100),
                        TextEntry::make('user.name')
                            ->label('Driver Name'),
                        TextEntry::make('user.email')
                            ->label('Email Address'),
                        TextEntry::make('user.phone')
                            ->label('Phone Number'),
                        TextEntry::make('license_number')
                            ->label('License Number'),
                        TextEntry::make('license_expiry')
                            ->label('License Expiry')
                            ->date()
                            ->color(fn(string $state): string => match (true) {
                                strtotime($state) < strtotime('+30 days') => 'danger',
                                strtotime($state) < strtotime('+90 days') => 'warning',
                                default => 'success',
                            }),
                        TextEntry::make('status')
                            ->label('Driver Status')
                            ->badge()
                            ->color(fn(DriverStatus $state): string => $state->color()),
                        TextEntry::make('is_online')
                            ->label('Online Status')
                            ->badge()
                            ->color(fn(bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn(bool $state): string => $state ? 'Online' : 'Offline'),
                    ])->columns(2),

                Section::make('Performance Statistics')
                    ->schema([
                        TextEntry::make('total_trips')
                            ->label('Total Trips')
                            ->formatStateUsing(fn($record) => $record->trips()->count()),
                        TextEntry::make('completed_trips')
                            ->label('Completed Trips')
                            ->formatStateUsing(fn($record) => $record->trips()->where('status', 'completed')->count()),
                        TextEntry::make('total_earnings')
                            ->label('Total Earnings')
                            ->formatStateUsing(fn($record) => '$' . number_format($record->trips()->where('status', 'completed')->sum('fare_amount'), 2)),
                        TextEntry::make('average_rating')
                            ->label('Average Rating')
                            ->formatStateUsing(fn($record) => number_format($record->averageRating(), 1) . '/5.0'),
                        TextEntry::make('total_reviews')
                            ->label('Total Reviews')
                            ->formatStateUsing(fn($record) => $record->totalReviews()),
                        TextEntry::make('pending_reviews')
                            ->label('Pending Reviews')
                            ->formatStateUsing(fn($record) => $record->totalPendingReviews()),
                        TextEntry::make('total_transactions')
                            ->label('Total Transactions')
                            ->formatStateUsing(fn($record) => $record->transactions()->count()),
                        TextEntry::make('total_transaction_amount')
                            ->label('Transaction Amount')
                            ->formatStateUsing(fn($record) => '$' . number_format($record->transactions()->sum('amount'), 2)),
                    ])->columns(3),

                Section::make('Online Activity')
                    ->schema([
                        TextEntry::make('last_online_at')
                            ->label('Last Online')
                            ->dateTime(),
                        TextEntry::make('user.created_at')
                            ->label('Joined')
                            ->dateTime(),
                        TextEntry::make('user.updated_at')
                            ->label('Last Updated')
                            ->dateTime(),
                    ])->columns(3),
            ]);
    }
}
