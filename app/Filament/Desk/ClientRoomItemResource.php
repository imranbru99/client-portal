<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ClientRoomItemResource\Pages;
use App\Models\ClientRoomItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientRoomItemResource extends Resource
{
    protected static ?string $model = ClientRoomItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Client room';

    protected static ?string $modelLabel = 'Client Portal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\Toggle::make('visible')->label('Visible'),
                Forms\Components\DatePicker::make('updated_on')->label('Updated'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('visible')->label('Visible')->boolean(),
                Tables\Columns\TextColumn::make('updated_on')->label('Updated')->date()->sortable(),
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
