<?php

namespace App\Filament\Actions;

use App\Models\DriverApplication;
use App\Services\DriverApplicationService;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class ProcessDriverApplication extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'process';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Process Application')
            ->icon('heroicon-o-cog-6-tooth')
            ->color('primary')
            ->form([
                Section::make('Application Review')
                    ->schema([
                        Select::make('action')
                            ->label('Action')
                            ->options([
                                'approve' => 'Approve Application',
                                'reject' => 'Reject Application',
                                'withdraw' => 'Withdraw Application',
                            ])
                            ->required()
                            ->default('approve'),
                        Toggle::make('create_wallet')
                            ->label('Create Wallet')
                            ->default(true)
                            ->visible(fn(string $action): bool => $action === 'approve'),
                        Toggle::make('send_notification')
                            ->label('Send Notification to Applicant')
                            ->default(true),
                        Textarea::make('notes')
                            ->label('Internal Notes')
                            ->rows(3)
                            ->placeholder('Add any internal notes about this application...'),
                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->rows(3)
                            ->placeholder('Please provide a reason for rejection...')
                            ->required(fn(string $action): bool => $action === 'reject')
                            ->visible(fn(string $action): bool => $action === 'reject'),
                    ])
            ])
            ->action(function (DriverApplication $record, array $data): void {
                try {
                    $service = new DriverApplicationService();

                    switch ($data['action']) {
                        case 'approve':
                            $service->approveApplication($record);

                            // Create wallet if requested
                            if ($data['create_wallet'] && !$record->user->hasWallet()) {
                                $record->user->createWalletIfNotExists();
                            }

                            Notification::make()
                                ->title('Application Approved')
                                ->body('Driver application has been approved successfully.')
                                ->success()
                                ->send();
                            break;

                        case 'reject':
                            $service->rejectApplication($record, $data['rejection_reason']);

                            Notification::make()
                                ->title('Application Rejected')
                                ->body('Driver application has been rejected successfully.')
                                ->success()
                                ->send();
                            break;

                        case 'withdraw':
                            $service->withdrawApplication($record);

                            Notification::make()
                                ->title('Application Withdrawn')
                                ->body('Driver application has been withdrawn successfully.')
                                ->success()
                                ->send();
                            break;
                    }

                    // Send notification if requested
                    if ($data['send_notification']) {
                        // TODO: Implement notification sending
                        // $record->user->notify(new DriverApplicationProcessed($record, $data['action']));
                    }
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Processing Failed')
                        ->body('Failed to process application: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->visible(fn(DriverApplication $record): bool => $record->isPending());
    }
}
