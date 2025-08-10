<?php

namespace App\Filament\Resources\TripDestinationResource\Pages;

use App\Filament\Resources\TripDestinationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTripDestinations extends ListRecords
{
    protected static string $resource = TripDestinationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
