<?php

namespace App\Filament\Actions;

use App\Models\DriverApplication;
use App\Services\DriverApplicationService;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class ApproveDriverApplication extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'approve';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Approve Application')
            ->icon('heroicon-o-check')
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Approve Driver Application')
            ->modalDescription('Are you sure you want to approve this driver application? This will create a driver profile and vehicle record.')
            ->modalSubmitActionLabel('Yes, approve')
            ->modalCancelActionLabel('Cancel')
            ->action(function (DriverApplication $record): void {
                try {
                    $service = new DriverApplicationService();
                    $service->approveApplication($record);

                    Notification::make()
                        ->title('Application Approved')
                        ->body('Driver application has been approved successfully.')
                        ->success()
                        ->send();
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Approval Failed')
                        ->body('Failed to approve application: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->visible(fn(DriverApplication $record): bool => $record->isPending());
    }
}
