<?php

namespace App\Filament\Resources\DriverApplicationResource\Pages;

use App\Filament\Resources\DriverApplicationResource;
use App\Enums\DriverApplicationStatus;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Infolist;

class ViewDriverApplication extends ViewRecord
{
    protected static string $resource = DriverApplicationResource::class;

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
                Section::make('Applicant Information')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Applicant'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn(DriverApplicationStatus $state): string => match ($state->value) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'withdrawn' => 'gray',
                                default => 'gray',
                            }),
                    ])->columns(2),

                Section::make('Personal Documents')
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Profile Photo')
                            ->circular()
                            ->size(100)
                            ->getStateUsing(fn($record): ?string => $record->getAvatarUrl()),
                        ImageEntry::make('personal_id_front')
                            ->label('Personal ID (Front)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getPersonalIdFrontUrl()),
                        ImageEntry::make('personal_id_back')
                            ->label('Personal ID (Back)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getPersonalIdBackUrl()),
                    ])->columns(3),

                Section::make('Driver License')
                    ->schema([
                        ImageEntry::make('driver_license_front')
                            ->label('Driver License (Front)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getDriverLicenseFrontUrl()),
                        ImageEntry::make('driver_license_back')
                            ->label('Driver License (Back)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getDriverLicenseBackUrl()),
                    ])->columns(2),

                Section::make('License Information')
                    ->schema([
                        TextEntry::make('license_number'),
                        TextEntry::make('license_expiry')
                            ->date(),
                    ])->columns(2),

                Section::make('Vehicle Information')
                    ->schema([
                        TextEntry::make('vehicle_make'),
                        TextEntry::make('vehicle_model'),
                        TextEntry::make('vehicle_year'),
                        TextEntry::make('vehicle_color'),
                        TextEntry::make('vehicle_license_plate'),
                        TextEntry::make('vehicle_vin'),
                        TextEntry::make('vehicle_type'),
                        TextEntry::make('vehicle_capacity'),
                    ])->columns(2),

                Section::make('Vehicle Photos')
                    ->schema([
                        ImageEntry::make('car_front')
                            ->label('Car Photo (Front)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getCarFrontUrl()),
                        ImageEntry::make('car_back')
                            ->label('Car Photo (Back)')
                            ->size(200)
                            ->getStateUsing(fn($record): ?string => $record->getCarBackUrl()),
                    ])->columns(2),

                Section::make('Review Information')
                    ->schema([
                        TextEntry::make('submitted_at')
                            ->dateTime(),
                        TextEntry::make('reviewed_at')
                            ->dateTime(),
                        TextEntry::make('reviewer.name')
                            ->label('Reviewed By'),
                        TextEntry::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->markdown(),
                        TextEntry::make('notes')
                            ->label('Notes')
                            ->markdown(),
                    ])->columns(2),
            ]);
    }
}
