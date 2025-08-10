<?php

namespace App\Filament\Resources\AddressResource\Pages;

use App\Filament\Resources\AddressResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewAddress extends ViewRecord
{
    protected static string $resource = AddressResource::class;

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
                Infolists\Components\Section::make('Address Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('addressable_type')
                            ->label('Owner Type')
                            ->formatStateUsing(fn(string $state): string => class_basename($state)),

                        Infolists\Components\TextEntry::make('addressable_id')
                            ->label('Owner ID'),

                        Infolists\Components\TextEntry::make('name')
                            ->label('Address Label'),

                        Infolists\Components\TextEntry::make('type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'home' => 'success',
                                'work' => 'info',
                                'other' => 'gray',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Address Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('street_address')
                            ->label('Street Address')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('city')
                            ->label('City'),

                        Infolists\Components\TextEntry::make('state')
                            ->label('State'),

                        Infolists\Components\TextEntry::make('postal_code')
                            ->label('Postal Code'),

                        Infolists\Components\TextEntry::make('country')
                            ->label('Country'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Coordinates')
                    ->schema([
                        Infolists\Components\TextEntry::make('location.latitude')
                            ->label('Latitude'),

                        Infolists\Components\TextEntry::make('location.longitude')
                            ->label('Longitude'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Settings')
                    ->schema([
                        Infolists\Components\IconEntry::make('is_default')
                            ->label('Default Address')
                            ->boolean(),

                        Infolists\Components\IconEntry::make('is_active')
                            ->label('Active Status')
                            ->boolean(),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Full Address')
                    ->schema([
                        Infolists\Components\TextEntry::make('full_address')
                            ->label('Complete Address')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
