<?php

namespace App\Filament\Resources\ServiceTypeResource\Pages;

use App\Filament\Resources\ServiceTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewServiceType extends ViewRecord
{
    protected static string $resource = ServiceTypeResource::class;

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
                Infolists\Components\Section::make('Basic Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('Service Name'),

                        Infolists\Components\TextEntry::make('description')
                            ->label('Description'),

                        Infolists\Components\TextEntry::make('icon')
                            ->label('Icon'),

                        Infolists\Components\ColorEntry::make('color')
                            ->label('Color'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Pricing Configuration')
                    ->schema([
                        Infolists\Components\TextEntry::make('price_per_km')
                            ->label('Price per Kilometer')
                            ->money('USD')
                            ->suffix('/km'),

                        Infolists\Components\TextEntry::make('waiting_time_free_minutes')
                            ->label('Free Waiting Time')
                            ->suffix(' minutes'),

                        Infolists\Components\TextEntry::make('waiting_time_price_per_minute')
                            ->label('Waiting Time Price')
                            ->money('USD')
                            ->suffix('/minute'),

                        Infolists\Components\TextEntry::make('cancellation_fee')
                            ->label('Cancellation Fee')
                            ->money('USD'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Settings')
                    ->schema([
                        Infolists\Components\IconEntry::make('is_active')
                            ->label('Active Status')
                            ->boolean(),

                        Infolists\Components\TextEntry::make('sort_order')
                            ->label('Sort Order'),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
