<?php

namespace App\Filament\Resources;

use App\Enums\TripStatus;
use App\Filament\Resources\TripResource\Pages;
use App\Filament\Resources\TripResource\RelationManagers;
use App\Models\Trip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Transportation';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Trip Information')
                    ->schema([
                        Forms\Components\Select::make('passenger_id')
                            ->relationship('passenger', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('driver_id')
                            ->relationship('driver', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('vehicle_id')
                            ->relationship('vehicle', 'model')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('service_type_id')
                            ->relationship('serviceType', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('pickup_location')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('dropoff_location')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DateTimePicker::make('pickup_time')
                            ->required(),
                        Forms\Components\DateTimePicker::make('dropoff_time'),
                        Forms\Components\Select::make('status')
                            ->options(TripStatus::options())
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Location Coordinates')
                    ->schema([
                        Forms\Components\TextInput::make('pickup_coordinates.latitude')
                            ->label('Pickup Latitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('pickup_coordinates.longitude')
                            ->label('Pickup Longitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('dropoff_coordinates.latitude')
                            ->label('Dropoff Latitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('dropoff_coordinates.longitude')
                            ->label('Dropoff Longitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('current_location.latitude')
                            ->label('Current Latitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('current_location.longitude')
                            ->label('Current Longitude')
                            ->numeric()
                            ->step(0.00000001),
                    ])->columns(2),

                Forms\Components\Section::make('Financial Information')
                    ->schema([
                        Forms\Components\TextInput::make('fare_amount')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('distance')
                            ->numeric()
                            ->suffix('km'),
                        Forms\Components\TextInput::make('duration')
                            ->numeric()
                            ->suffix('minutes'),
                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'cash' => 'Cash',
                                'card' => 'Card',
                                'wallet' => 'Wallet',
                            ]),
                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make('Cancellation')
                    ->schema([
                        Forms\Components\Textarea::make('cancellation_reason')
                            ->rows(3),
                        Forms\Components\Select::make('cancelled_by')
                            ->options([
                                'passenger' => 'Passenger',
                                'driver' => 'Driver',
                                'system' => 'System',
                            ]),
                        Forms\Components\DateTimePicker::make('cancelled_at'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Trip ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('passenger.name')
                    ->label('Passenger')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Driver')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Service Type')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('vehicle.model')
                    ->label('Vehicle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pickup_location')
                    ->label('Pickup')
                    ->limit(20),
                Tables\Columns\TextColumn::make('dropoff_location')
                    ->label('Dropoff')
                    ->limit(20),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(TripStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('fare_amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('distance')
                    ->suffix(' km')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pickup_time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(TripStatus::options())
                    ->native(),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                    ])
                    ->native(),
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
            RelationManagers\ReviewsRelationManager::class,
            RelationManagers\TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrips::route('/'),
            'create' => Pages\CreateTrip::route('/create'),
            'view' => Pages\ViewTrip::route('/{record}'),
            'edit' => Pages\EditTrip::route('/{record}/edit'),
        ];
    }
}
