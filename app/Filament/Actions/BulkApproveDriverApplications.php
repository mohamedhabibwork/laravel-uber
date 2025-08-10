<?php

namespace App\Filament\Actions;

use App\Models\DriverApplication;
use App\Services\DriverApplicationService;
use Filament\Tables\Actions\BulkAction;
use Filament\Notifications\Notification;

class BulkApproveDriverApplications extends BulkAction
{
    public static function getDefaultName(): ?string
    {
        return 'bulk_approve';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Approve Selected')
            ->icon('heroicon-o-check')
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Approve Selected Applications')
            ->modalDescription('Are you sure you want to approve the selected driver applications? This will create driver profiles and vehicle records for all selected applications.')
            ->modalSubmitActionLabel('Yes, approve all')
            ->modalCancelActionLabel('Cancel')
            ->action(function (array $records): void {
                $service = new DriverApplicationService();
                $successCount = 0;
                $errorCount = 0;

                foreach ($records as $record) {
                    try {
                        if ($record->isPending()) {
                            $service->approveApplication($record);
                            $successCount++;
                        }
                    } catch (\Exception $e) {
                        $errorCount++;
                    }
                }

                if ($successCount > 0) {
                    Notification::make()
                        ->title('Applications Approved')
                        ->body("Successfully approved {$successCount} application(s).")
                        ->success()
                        ->send();
                }

                if ($errorCount > 0) {
                    Notification::make()
                        ->title('Some Approvals Failed')
                        ->body("Failed to approve {$errorCount} application(s).")
                        ->danger()
                        ->send();
                }
            })
            ->deselectRecordsAfterCompletion();
    }
}
