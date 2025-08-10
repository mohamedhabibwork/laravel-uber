<?php

namespace App\Filament\Resources\ReviewResource\Pages;

use App\Filament\Resources\ReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class ViewReview extends ViewRecord
{
    protected static string $resource = ReviewResource::class;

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
                Section::make('Review Information')
                    ->schema([
                        TextEntry::make('id')
                            ->label('Review ID'),
                        TextEntry::make('reviewable_type')
                            ->label('Reviewable Type')
                            ->formatStateUsing(fn(string $state): string => class_basename($state)),
                        TextEntry::make('reviewable_id')
                            ->label('Reviewable ID'),
                        TextEntry::make('reviewer.name')
                            ->label('Reviewer'),
                        TextEntry::make('rating')
                            ->label('Rating')
                            ->suffix('/ 5.0'),
                        TextEntry::make('title')
                            ->label('Title'),
                        TextEntry::make('comment')
                            ->label('Comment')
                            ->markdown(),
                        TextEntry::make('metadata')
                            ->label('Additional Data')
                            ->listWithLineBreaks(),
                    ])->columns(2),

                Section::make('Approval Status')
                    ->schema([
                        TextEntry::make('is_approved')
                            ->label('Approved')
                            ->badge()
                            ->color(fn(bool $state): string => $state ? 'success' : 'warning')
                            ->formatStateUsing(fn(bool $state): string => $state ? 'Approved' : 'Pending'),
                        TextEntry::make('approved_at')
                            ->label('Approved At')
                            ->dateTime(),
                        TextEntry::make('approver.name')
                            ->label('Approved By'),
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                    ])->columns(2),
            ]);
    }
}
