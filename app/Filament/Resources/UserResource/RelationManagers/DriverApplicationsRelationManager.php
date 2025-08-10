<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Enums\DriverApplicationStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DriverApplicationsRelationManager extends RelationManager
{
    protected static string $relationship = 'driverApplications';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('license_number')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('license_expiry')
                    ->required(),
                Forms\Components\TextInput::make('vehicle_make')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_model')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_year')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('vehicle_color')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_license_plate')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_vin')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('vehicle_type')
                    ->options([
                        'sedan' => 'Sedan',
                        'suv' => 'SUV',
                        'hatchback' => 'Hatchback',
                        'wagon' => 'Wagon',
                        'coupe' => 'Coupe',
                        'convertible' => 'Convertible',
                        'pickup' => 'Pickup',
                        'van' => 'Van',
                        'minivan' => 'Minivan',
                        'truck' => 'Truck',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('vehicle_capacity')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('status')
                    ->options(DriverApplicationStatus::options())
                    ->required(),
                Forms\Components\Textarea::make('rejection_reason')
                    ->rows(3),
                Forms\Components\Textarea::make('notes')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Application ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('license_number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vehicle_make')
                    ->label('Vehicle')
                    ->formatStateUsing(fn($record): string => "{$record->vehicle_make} {$record->vehicle_model} ({$record->vehicle_year})")
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle_license_plate')
                    ->label('License Plate')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(DriverApplicationStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('submitted_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reviewed_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(DriverApplicationStatus::options())
                    ->native(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
