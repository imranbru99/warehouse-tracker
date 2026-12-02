<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WareBinResource\Pages;
use App\Models\WareBin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WareBinResource extends Resource
{
    protected static ?string $model = WareBin::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Warehouse';

    protected static ?string $modelLabel = 'Warehouse Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('bin')->label('Bin')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle')->label('Aisle')->required()->maxLength(180),
                Forms\Components\TextInput::make('should_hold')->label('Should hold')->required()->maxLength(180),
                Forms\Components\Toggle::make('checked')->label('Checked'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bin')->label('Bin')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('should_hold')->label('Should hold')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('checked')->label('Checked')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
