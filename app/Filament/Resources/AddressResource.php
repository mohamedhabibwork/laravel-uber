<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AddressResource\Pages;
use App\Models\Address;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AddressResource extends Resource
{
    protected static ?string $model = Address::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Users';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Address Information')
                    ->schema([
                        Forms\Components\Select::make('addressable_type')
                            ->label('Addressable Type')
                            ->options([
                                'App\Models\User' => 'User',
                                'App\Models\Driver' => 'Driver',
                            ])
                            ->required()
                            ->searchable(),

                        Forms\Components\TextInput::make('addressable_id')
                            ->label('Addressable ID')
                            ->required()
                            ->numeric(),

                        Forms\Components\Select::make('type')
                            ->options([
                                'home' => 'Home',
                                'work' => 'Work',
                                'other' => 'Other',
                            ])
                            ->required()
                            ->default('other'),

                        Forms\Components\TextInput::make('name')
                            ->label('Address Name/Label')
                            ->helperText('Optional name for this address (e.g., "Home", "Office")')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Address Details')
                    ->schema([
                        Forms\Components\Textarea::make('street_address')
                            ->label('Street Address')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('city')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('state')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('postal_code')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('country')
                            ->default('US')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Coordinates')
                    ->schema([
                        Forms\Components\TextInput::make('location.latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->step(0.00000001)
                            ->helperText('Latitude coordinate (optional)'),

                        Forms\Components\TextInput::make('location.longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->step(0.00000001)
                            ->helperText('Longitude coordinate (optional)'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\Toggle::make('is_default')
                            ->label('Default Address')
                            ->helperText('Only one default address per user/driver'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('addressable_type')
                    ->label('Type')
                    ->formatStateUsing(fn(string $state): string => class_basename($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('addressable_id')
                    ->label('Owner ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Label')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'home' => 'success',
                        'work' => 'info',
                        'other' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('street_address')
                    ->label('Address')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('city')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('state')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_default')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'home' => 'Home',
                        'work' => 'Work',
                        'other' => 'Other',
                    ]),

                Tables\Filters\TernaryFilter::make('is_default')
                    ->label('Default Address'),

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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAddresses::route('/'),
            'create' => Pages\CreateAddress::route('/create'),
            'view' => Pages\ViewAddress::route('/{record}'),
            'edit' => Pages\EditAddress::route('/{record}/edit'),
        ];
    }
}
