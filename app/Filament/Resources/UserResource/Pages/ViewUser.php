<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Enums\LoginType;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Infolist;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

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
                Section::make('User Information')
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Profile Photo')
                            ->circular()
                            ->size(100)
                            ->getStateUsing(fn($record): ?string => $record->getAvatarUrl()),
                        TextEntry::make('name')
                            ->label('Full Name'),
                        TextEntry::make('email')
                            ->label('Email Address'),
                        TextEntry::make('phone')
                            ->label('Phone Number'),
                        TextEntry::make('pin_code')
                            ->label('PIN Code'),
                        TextEntry::make('login_type')
                            ->label('User Type')
                            ->badge()
                            ->color(fn(LoginType $state): string => $state->color()),
                        TextEntry::make('is_active')
                            ->label('Account Status')
                            ->badge()
                            ->color(fn(bool $state): string => $state ? 'success' : 'danger')
                            ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive'),
                        TextEntry::make('referral_code')
                            ->label('Referral Code'),
                        TextEntry::make('email_verified_at')
                            ->label('Email Verified At')
                            ->dateTime(),
                        TextEntry::make('phone_verified_at')
                            ->label('Phone Verified At')
                            ->dateTime(),
                    ])->columns(2),

                Section::make('Account Statistics')
                    ->schema([
                        TextEntry::make('wallets_count')
                            ->label('Wallets')
                            ->formatStateUsing(fn($record) => $record->wallets()->count()),
                        TextEntry::make('trips_count')
                            ->label('Trips')
                            ->formatStateUsing(fn($record) => $record->trips()->count()),
                        TextEntry::make('total_spent')
                            ->label('Total Spent')
                            ->formatStateUsing(fn($record) => '$' . number_format($record->trips()->sum('fare_amount'), 2)),
                        TextEntry::make('applications_count')
                            ->label('Driver Applications')
                            ->formatStateUsing(fn($record) => $record->driverApplications()->count()),
                        TextEntry::make('average_rating')
                            ->label('Average Rating')
                            ->formatStateUsing(fn($record) => number_format($record->averageRating(), 1) . '/5.0'),
                        TextEntry::make('total_reviews')
                            ->label('Total Reviews')
                            ->formatStateUsing(fn($record) => $record->totalReviews()),
                        TextEntry::make('total_transactions')
                            ->label('Total Transactions')
                            ->formatStateUsing(fn($record) => $record->transactions()->count()),
                        TextEntry::make('total_transaction_amount')
                            ->label('Transaction Amount')
                            ->formatStateUsing(fn($record) => '$' . number_format($record->transactions()->sum('amount'), 2)),
                    ])->columns(3),

                Section::make('Account Timeline')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Joined')
                            ->dateTime(),
                        TextEntry::make('email_verified_at')
                            ->label('Email Verified')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime(),
                    ])->columns(3),
            ]);
    }
}
