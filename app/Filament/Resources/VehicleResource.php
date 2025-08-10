<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Filament\Resources\VehicleResource\RelationManagers;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Driver Management';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Vehicle Information')
                    ->schema([
                        Forms\Components\Select::make('driver_id')
                            ->relationship('driver.user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Driver'),
                        Forms\Components\TextInput::make('make')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('model')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('year')
                            ->required()
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y') + 1),
                        Forms\Components\TextInput::make('color')
                            ->required()
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Registration & Insurance')
                    ->schema([
                        Forms\Components\TextInput::make('license_plate')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('vin')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('VIN'),
                        Forms\Components\Select::make('vehicle_type')
                            ->options(\App\Enums\VehicleType::options())
                            ->required()
                            ->default(\App\Enums\VehicleType::SEDAN)
                            ->native(),
                        Forms\Components\TextInput::make('capacity')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(20)
                            ->default(4),
                    ])->columns(2),

                Forms\Components\Section::make('Status & Documents')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Vehicle')
                            ->default(true),
                        Forms\Components\DatePicker::make('registration_expiry')
                            ->required()
                            ->minDate(now()),
                        Forms\Components\DatePicker::make('insurance_expiry')
                            ->required()
                            ->minDate(now()),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Driver')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Vehicle')
                    ->searchable(['make', 'model', 'year'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('color')
                    ->searchable(),
                Tables\Columns\TextColumn::make('license_plate')
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle_type')
                    ->badge()
                    ->color(fn(\App\Enums\VehicleType $state): string => $state->color()),
                Tables\Columns\TextColumn::make('capacity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('registration_expiry')
                    ->date()
                    ->sortable()
                    ->color(fn(string $state): string => match (true) {
                        strtotime($state) < strtotime('+30 days') => 'danger',
                        strtotime($state) < strtotime('+90 days') => 'warning',
                        default => 'success',
                    }),
                Tables\Columns\TextColumn::make('insurance_expiry')
                    ->date()
                    ->sortable()
                    ->color(fn(string $state): string => match (true) {
                        strtotime($state) < strtotime('+30 days') => 'danger',
                        strtotime($state) < strtotime('+90 days') => 'warning',
                        default => 'success',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('vehicle_type')
                    ->options(\App\Enums\VehicleType::options())
                    ->native(),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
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
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
