<?php

namespace App\Filament\Resources;

use App\Enums\DriverApplicationStatus;
use App\Enums\VehicleType;
use App\Filament\Actions\ApproveDriverApplication;
use App\Filament\Actions\BulkApproveDriverApplications;
use App\Filament\Actions\ProcessDriverApplication;
use App\Filament\Actions\RejectDriverApplication;
use App\Filament\Actions\WithdrawDriverApplication;
use App\Filament\Resources\DriverApplicationResource\Pages;
use App\Models\DriverApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverApplicationResource extends Resource
{
    protected static ?string $model = DriverApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Driver Management';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Applicant Information')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Applicant'),
                        Forms\Components\Select::make('status')
                            ->options(DriverApplicationStatus::options())
                            ->required()
                            ->default(DriverApplicationStatus::PENDING)
                            ->native(),
                    ])->columns(2),

                Forms\Components\Section::make('Personal Documents')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar')
                            ->label('Profile Photo')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('200')
                            ->imageResizeTargetHeight('200')
                            ->directory('driver-applications/avatars')
                            ->visibility('public')
                            ->helperText('Upload a clear profile photo'),
                        Forms\Components\FileUpload::make('personal_id_front')
                            ->label('Personal ID (Front)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/personal-id')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload the front side of your government-issued ID'),
                        Forms\Components\FileUpload::make('personal_id_back')
                            ->label('Personal ID (Back)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/personal-id')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload the back side of your government-issued ID'),
                    ])->columns(3),

                Forms\Components\Section::make('Driver License')
                    ->schema([
                        Forms\Components\FileUpload::make('driver_license_front')
                            ->label('Driver License (Front)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/driver-license')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload the front side of your driver license'),
                        Forms\Components\FileUpload::make('driver_license_back')
                            ->label('Driver License (Back)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/driver-license')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload the back side of your driver license'),
                    ])->columns(2),

                Forms\Components\Section::make('License Information')
                    ->schema([
                        Forms\Components\TextInput::make('license_number')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\DatePicker::make('license_expiry')
                            ->required()
                            ->label('License Expiry Date'),
                    ])->columns(2),

                Forms\Components\Section::make('Vehicle Information')
                    ->schema([
                        Forms\Components\TextInput::make('vehicle_make')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vehicle_model')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vehicle_year')
                            ->required()
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y') + 1),
                        Forms\Components\TextInput::make('vehicle_color')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vehicle_license_plate')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('vehicle_vin')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('vehicle_type')
                            ->options(VehicleType::options())
                            ->required()
                            ->native(),
                        Forms\Components\TextInput::make('vehicle_capacity')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),
                    ])->columns(2),

                Forms\Components\Section::make('Vehicle Photos')
                    ->schema([
                        Forms\Components\FileUpload::make('car_front')
                            ->label('Car Photo (Front)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/vehicle-photos')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload a clear photo of the front of your vehicle'),
                        Forms\Components\FileUpload::make('car_back')
                            ->label('Car Photo (Back)')
                            ->image()
                            ->imageEditor()
                            ->directory('driver-applications/vehicle-photos')
                            ->visibility('public')
                            ->required()
                            ->helperText('Upload a clear photo of the back of your vehicle'),
                    ])->columns(2),

                Forms\Components\Section::make('Review Information')
                    ->schema([
                        Forms\Components\DateTimePicker::make('submitted_at')
                            ->label('Submitted At')
                            ->default(now()),
                        Forms\Components\DateTimePicker::make('reviewed_at')
                            ->label('Reviewed At'),
                        Forms\Components\Select::make('reviewed_by')
                            ->relationship('reviewer', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Reviewed By'),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->rows(3),
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Applicant')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Photo')
                    ->circular()
                    ->size(40)
                    ->getStateUsing(fn(DriverApplication $record): ?string => $record?->user?->getAvatarUrl()),
                Tables\Columns\TextColumn::make('license_number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vehicle_make')
                    ->label('Vehicle')
                    ->formatStateUsing(fn(DriverApplication $record): string => "{$record->vehicle_make} {$record->vehicle_model} ({$record->vehicle_year})")
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle_license_plate')
                    ->label('License Plate')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(DriverApplicationStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('submitted_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reviewed_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewed By')
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(DriverApplicationStatus::options())
                    ->native(),
                Tables\Filters\Filter::make('submitted_at')
                    ->form([
                        Forms\Components\DatePicker::make('submitted_at')
                            ->label('Submitted Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['submitted_at'], fn(Builder $query, $date): Builder => $query->whereDate('submitted_at', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                ProcessDriverApplication::make(),
                ApproveDriverApplication::make(),
                RejectDriverApplication::make(),
                WithdrawDriverApplication::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    BulkApproveDriverApplications::make(),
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
            'index' => Pages\ListDriverApplications::route('/'),
            'create' => Pages\CreateDriverApplication::route('/create'),
            'view' => Pages\ViewDriverApplication::route('/{record}'),
            'edit' => Pages\EditDriverApplication::route('/{record}/edit'),
        ];
    }
}
