<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Review Information')
                    ->schema([
                        Forms\Components\Select::make('reviewable_type')
                            ->label('Reviewable Type')
                            ->options([
                                'App\Models\User' => 'User',
                                'App\Models\Driver' => 'Driver',
                                'App\Models\Trip' => 'Trip',
                            ])
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('reviewable_id')
                            ->label('Reviewable ID')
                            ->required()
                            ->numeric(),
                        Forms\Components\Select::make('reviewer_id')
                            ->relationship('reviewer', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('rating')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.1),
                        Forms\Components\TextInput::make('title')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('comment')
                            ->rows(3),
                        Forms\Components\KeyValue::make('metadata')
                            ->label('Additional Data'),
                    ])->columns(2),

                Forms\Components\Section::make('Approval')
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label('Approved')
                            ->default(false),
                        Forms\Components\DateTimePicker::make('approved_at')
                            ->label('Approved At'),
                        Forms\Components\Select::make('approved_by')
                            ->relationship('approver', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Approved By'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Review ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reviewable_type')
                    ->label('Type')
                    ->formatStateUsing(fn(string $state): string => class_basename($state))
                    ->badge(),
                Tables\Columns\TextColumn::make('reviewable_id')
                    ->label('Item ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric(
                        decimalPlaces: 1,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    )
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->limit(30)
                    ->searchable(),
                Tables\Columns\TextColumn::make('comment')
                    ->limit(40),
                Tables\Columns\IconColumn::make('is_approved')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('approved_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('reviewable_type')
                    ->options([
                        'App\Models\User' => 'User',
                        'App\Models\Driver' => 'Driver',
                        'App\Models\Trip' => 'Trip',
                    ])
                    ->native(),
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Approval Status'),
                Tables\Filters\Filter::make('rating')
                    ->form([
                        Forms\Components\TextInput::make('min_rating')
                            ->label('Minimum Rating')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5),
                        Forms\Components\TextInput::make('max_rating')
                            ->label('Maximum Rating')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['min_rating'],
                            fn($query, $rating) => $query->where('rating', '>=', $rating)
                        )->when(
                            $data['max_rating'],
                            fn($query, $rating) => $query->where('rating', '<=', $rating)
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'view' => Pages\ViewReview::route('/{record}'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
