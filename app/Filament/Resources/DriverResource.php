<?php

namespace App\Filament\Resources;

use App\Enums\DriverStatus;
use App\Filament\Resources\DriverResource\Pages;
use App\Filament\Resources\DriverResource\RelationManagers;
use App\Models\Driver;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Driver Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Driver Information')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('license_number')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('license_expiry')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options(DriverStatus::options())
                            ->required(),
                        Forms\Components\TextInput::make('rating')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.1),
                        Forms\Components\Select::make('default_vehicle_id')
                            ->relationship('vehicles', 'model')
                            ->label('Default Vehicle')
                            ->searchable()
                            ->preload()
                            ->helperText('Select the driver\'s preferred vehicle'),
                    ])->columns(2),

                Forms\Components\Section::make('Status & Performance')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(\App\Enums\DriverStatus::options())
                            ->required()
                            ->default(\App\Enums\DriverStatus::INACTIVE)
                            ->native(),
                        Forms\Components\TextInput::make('rating')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.01)
                            ->default(0.00),
                        Forms\Components\TextInput::make('total_trips')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('total_earnings')
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                    ])->columns(2),

                Forms\Components\Section::make('Online Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_online')
                            ->label('Currently Online')
                            ->default(false),
                        Forms\Components\DateTimePicker::make('last_online_at')
                            ->label('Last Online At'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Driver Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('license_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(\App\Enums\DriverStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric(
                        decimalPlaces: 2,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    )
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_trips')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_earnings')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_online')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('license_expiry')
                    ->date()
                    ->sortable()
                    ->color(fn(string $state): string => match (true) {
                        strtotime($state) < strtotime('+30 days') => 'danger',
                        strtotime($state) < strtotime('+90 days') => 'warning',
                        default => 'success',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(\App\Enums\DriverStatus::options())
                    ->native(),
                Tables\Filters\TernaryFilter::make('is_online')
                    ->label('Online Status'),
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
            \App\Filament\Resources\DriverResource\RelationManagers\VehiclesRelationManager::class,
            \App\Filament\Resources\DriverResource\RelationManagers\TripsRelationManager::class,
            \App\Filament\Resources\DriverResource\RelationManagers\ReviewsRelationManager::class,
            \App\Filament\Resources\DriverResource\RelationManagers\TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'view' => Pages\ViewDriver::route('/{record}'),
            'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}
