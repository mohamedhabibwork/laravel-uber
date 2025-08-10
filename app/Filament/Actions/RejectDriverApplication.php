<?php

namespace App\Filament\Actions;

use App\Models\DriverApplication;
use App\Services\DriverApplicationService;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class RejectDriverApplication extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'reject';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Reject Application')
            ->icon('heroicon-o-x-mark')
            ->color('danger')
            ->form([
                Textarea::make('rejection_reason')
                    ->label('Rejection Reason')
                    ->required()
                    ->rows(3)
                    ->placeholder('Please provide a reason for rejection...'),
            ])
            ->action(function (DriverApplication $record, array $data): void {
                try {
                    $service = new DriverApplicationService();
                    $service->rejectApplication($record, $data['rejection_reason']);

                    Notification::make()
                        ->title('Application Rejected')
                        ->body('Driver application has been rejected successfully.')
                        ->success()
                        ->send();
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Rejection Failed')
                        ->body('Failed to reject application: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->visible(fn(DriverApplication $record): bool => $record->isPending());
    }
}
