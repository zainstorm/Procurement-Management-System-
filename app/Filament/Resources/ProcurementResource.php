<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProcurementResource\Pages;
use App\Models\Procurement;
use App\Models\Completed;
use App\Models\Received;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProcurementResource extends Resource
{
    protected static ?string $model = Procurement::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Procurements';

    protected static ?string $modelLabel = 'Procurement';

    protected static ?string $pluralModelLabel = 'Procurements';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('type')
                    ->label('Procurement Type')
                    ->options([
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                    ])
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'department_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('user_id')
                    ->label('Created By')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'stationery' => 'info',
                        'car_expense' => 'warning',
                        'driver_expense' => 'success',
                        'operational_expense' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                        default => $state,
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('department.department_name')
                    ->label('Department')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Created By')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn (Procurement $record): string => $record->description)
                    ->wrap(),

                Tables\Columns\IconColumn::make('completed')
                    ->label('Completed')
                    ->boolean()
                    ->getStateUsing(fn (Procurement $record): bool => $record->isCompleted())
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\IconColumn::make('received')
                    ->label('Received')
                    ->boolean()
                    ->getStateUsing(fn (Procurement $record): bool => $record->isReceived())
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'department_name')
                    ->searchable()
                    ->preload()
                    ->native(false),

                Tables\Filters\Filter::make('completed')
                    ->label('Completed')
                    ->query(fn (Builder $query): Builder => $query->whereHas('completed')),

                Tables\Filters\Filter::make('received')
                    ->label('Received')
                    ->query(fn (Builder $query): Builder => $query->whereHas('received')),

                Tables\Filters\Filter::make('pending')
                    ->label('Pending')
                    ->query(fn (Builder $query): Builder => $query->whereDoesntHave('completed')),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\Action::make('mark_completed')
                    ->label('Mark as Completed')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Procurement $record) {
                        if (!$record->isCompleted()) {
                            Completed::create([
                                'procurement_id' => $record->id,
                                'user_id' => auth()->id(),
                                'timestamp' => now(),
                            ]);
                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Procurement marked as completed')
                                ->send();
                        }
                    })
                    ->visible(fn (Procurement $record) => !$record->isCompleted()),
                Actions\Action::make('mark_received')
                    ->label('Mark as Received')
                    ->icon('heroicon-o-check-badge')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (Procurement $record) {
                        if (!$record->isReceived() && $record->isCompleted()) {
                            Received::create([
                                'procurement_id' => $record->id,
                                'user_id' => auth()->id(),
                                'timestamp' => now(),
                            ]);
                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Procurement marked as received')
                                ->send();
                        }
                    })
                    ->visible(fn (Procurement $record) => $record->isCompleted() && !$record->isReceived()),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListProcurements::route('/'),
            'create' => Pages\CreateProcurement::route('/create'),
            'view' => Pages\ViewProcurement::route('/{record}'),
            'edit' => Pages\EditProcurement::route('/{record}/edit'),
        ];
    }
}
