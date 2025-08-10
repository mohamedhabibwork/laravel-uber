<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class ViewWallet extends ViewRecord
{
    protected static string $resource = WalletResource::class;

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
                Section::make('Wallet Information')
                    ->schema([
                        TextEntry::make('id')
                            ->label('Wallet ID'),
                        TextEntry::make('walletable_type')
                            ->label('Holder Type')
                            ->formatStateUsing(fn(string $state): string => class_basename($state)),
                        TextEntry::make('holder_name')
                            ->label('Wallet Holder'),
                        TextEntry::make('balance')
                            ->label('Current Balance')
                            ->money('USD'),
                        TextEntry::make('currency')
                            ->label('Currency')
                            ->badge(),
                        TextEntry::make('is_active')
                            ->label('Wallet Status')
                            ->badge()
                            ->color(fn(bool $state): string => $state ? 'success' : 'danger')
                            ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive'),
                    ])->columns(2),

                Section::make('Transaction Summary')
                    ->schema([
                        TextEntry::make('total_credited')
                            ->label('Total Credited')
                            ->money('USD'),
                        TextEntry::make('total_debited')
                            ->label('Total Debited')
                            ->money('USD'),
                        TextEntry::make('transactions_count')
                            ->label('Total Transactions')
                            ->getStateUsing(fn($record): int => $record->transactions()->count()),
                        TextEntry::make('credit_transactions_count')
                            ->label('Credit Transactions')
                            ->getStateUsing(fn($record): int => $record->transactions()->where('type', 'credit')->count()),
                        TextEntry::make('debit_transactions_count')
                            ->label('Debit Transactions')
                            ->getStateUsing(fn($record): int => $record->transactions()->where('type', 'debit')->count()),
                        TextEntry::make('last_transaction_at')
                            ->label('Last Transaction')
                            ->dateTime(),
                    ])->columns(3),

                Section::make('Wallet Timeline')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime(),
                    ])->columns(2),
            ]);
    }
}
