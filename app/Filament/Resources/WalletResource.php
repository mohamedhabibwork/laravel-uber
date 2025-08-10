<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletResource\Pages;
use App\Filament\Resources\WalletResource\RelationManagers;
use App\Models\Wallet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Accounting';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Wallet Information')
                    ->schema([
                        Forms\Components\Select::make('walletable_type')
                            ->options([
                                'App\Models\User' => 'User',
                                'App\Models\Driver' => 'Driver',
                            ])
                            ->required()
                            ->native(),
                        Forms\Components\TextInput::make('walletable_id')
                            ->numeric()
                            ->required()
                            ->label('Wallet Holder ID'),
                        Forms\Components\TextInput::make('currency')
                            ->required()
                            ->maxLength(3)
                            ->default('USD'),
                        Forms\Components\TextInput::make('balance')
                            ->numeric()
                            ->required()
                            ->prefix('$'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Wallet')
                            ->default(true),
                    ])->columns(2),

                Forms\Components\Section::make('Transaction Summary')
                    ->schema([
                        Forms\Components\TextInput::make('total_credited')
                            ->numeric()
                            ->prefix('$')
                            ->disabled(),
                        Forms\Components\TextInput::make('total_debited')
                            ->numeric()
                            ->prefix('$')
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('last_transaction_at')
                            ->disabled(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('walletable_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => class_basename($state)),
                Tables\Columns\TextColumn::make('holder_name')
                    ->label('Holder')
                    ->searchable(),
                Tables\Columns\TextColumn::make('balance')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency')
                    ->badge(),
                Tables\Columns\TextColumn::make('total_credited')
                    ->money('USD')
                    ->label('Total Credited'),
                Tables\Columns\TextColumn::make('total_debited')
                    ->money('USD')
                    ->label('Total Debited'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('last_transaction_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('walletable_type')
                    ->options([
                        'App\Models\User' => 'User',
                        'App\Models\Driver' => 'Driver',
                    ])
                    ->native(),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\WalletResource\RelationManagers\TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWallets::route('/'),
            'create' => Pages\CreateWallet::route('/create'),
            'view' => Pages\ViewWallet::route('/{record}'),
            'edit' => Pages\EditWallet::route('/{record}/edit'),
        ];
    }
}
