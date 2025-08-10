<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TripDestinationResource\Pages;
use App\Filament\Resources\TripDestinationResource\RelationManagers;
use App\Models\TripDestination;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TripDestinationResource extends Resource
{
    protected static ?string $model = TripDestination::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Trip Management';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Destination Information')
                    ->schema([
                        Forms\Components\Select::make('trip_id')
                            ->relationship('trip', 'trip_number')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Trip'),
                        Forms\Components\TextInput::make('address')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->options(\App\Enums\DestinationType::options())
                            ->required()
                            ->default(\App\Enums\DestinationType::PICKUP)
                            ->native(),
                        Forms\Components\TextInput::make('sequence')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Location')
                    ->schema([
                        Forms\Components\TextInput::make('location.lat')
                            ->label('Latitude')
                            ->numeric()
                            ->step(0.000001)
                            ->required(),
                        Forms\Components\TextInput::make('location.lng')
                            ->label('Longitude')
                            ->numeric()
                            ->step(0.000001)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Timestamps')
                    ->schema([
                        Forms\Components\DateTimePicker::make('arrived_at')
                            ->label('Arrived At'),
                        Forms\Components\DateTimePicker::make('departed_at')
                            ->label('Departed At'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('trip.trip_number')
                    ->label('Trip #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('address')
                    ->searchable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn(\App\Enums\DestinationType $state): string => $state->color()),
                Tables\Columns\TextColumn::make('sequence')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('location.lat')
                    ->label('Latitude')
                    ->numeric(
                        decimalPlaces: 6,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    ),
                Tables\Columns\TextColumn::make('location.lng')
                    ->label('Longitude')
                    ->numeric(
                        decimalPlaces: 6,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    ),
                Tables\Columns\TextColumn::make('arrived_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('departed_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(\App\Enums\DestinationType::options())
                    ->native(),
            ])
            ->actions([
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTripDestinations::route('/'),
            'create' => Pages\CreateTripDestination::route('/create'),
            'edit' => Pages\EditTripDestination::route('/{record}/edit'),
        ];
    }
}
