<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VendorResource\Pages;
use App\Models\Vendor;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Vendors';

    protected static ?string $modelLabel = 'Vendor';

    protected static ?string $pluralModelLabel = 'Vendors';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Vendor Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone_no')
                    ->label('Phone Number')
                    ->tel()
                    ->maxLength(255)
                    ->nullable(),

                Forms\Components\Textarea::make('address')
                    ->label('Address')
                    ->rows(3)
                    ->columnSpanFull()
                    ->nullable(),


                    Forms\Components\Select::make('type')
                    ->label('Vendor Type')
                    ->options([
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                    ])
                    ->required()
                    ->native(false),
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

                Tables\Columns\TextColumn::make('name')
                    ->label('Vendor Name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone_no')
                    ->label('Phone Number')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Address')
                    ->limit(50)
                    ->tooltip(fn (Vendor $record): string => $record->address ?? '')
                    ->wrap()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Vendor Type')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                        default => $state ?? 'N/A',
                    })
                    ->badge()
                    ->color('info'),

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
                    ->label('Vendor Type')
                    ->options([
                        'stationery' => 'Stationery',
                        'car_expense' => 'Car Expense',
                        'driver_expense' => 'Driver Expense',
                        'operational_expense' => 'Operational Expense',
                    ])
                    ->native(false),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name', 'asc');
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
            'index' => Pages\ListVendors::route('/'),
            'create' => Pages\CreateVendor::route('/create'),
            'view' => Pages\ViewVendor::route('/{record}'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}



