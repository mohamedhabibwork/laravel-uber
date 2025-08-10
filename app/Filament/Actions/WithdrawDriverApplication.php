<?php

namespace App\Filament\Actions;

use App\Models\DriverApplication;
use App\Services\DriverApplicationService;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class WithdrawDriverApplication extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'withdraw';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Withdraw Application')
            ->icon('heroicon-o-arrow-uturn-left')
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading('Withdraw Driver Application')
            ->modalDescription('Are you sure you want to withdraw this driver application? This action cannot be undone.')
            ->modalSubmitActionLabel('Yes, withdraw')
            ->modalCancelActionLabel('Cancel')
            ->action(function (DriverApplication $record): void {
                try {
                    $service = new DriverApplicationService();
                    $service->withdrawApplication($record);

                    Notification::make()
                        ->title('Application Withdrawn')
                        ->body('Driver application has been withdrawn successfully.')
                        ->success()
                        ->send();
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Withdrawal Failed')
                        ->body('Failed to withdraw application: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->visible(fn(DriverApplication $record): bool => $record->isPending());
    }
}
