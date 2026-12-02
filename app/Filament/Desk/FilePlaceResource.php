<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FilePlaceResource\Pages;
use App\Models\FilePlace;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FilePlaceResource extends Resource
{
    protected static ?string $model = FilePlace::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Files';

    protected static ?string $modelLabel = 'File Organizer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('file_name')->label('File')->required()->maxLength(180),
                Forms\Components\TextInput::make('folder')->label('Folder')->required()->maxLength(180),
                Forms\Components\TextInput::make('rule')->label('Rule')->required()->maxLength(180),
                Forms\Components\Toggle::make('right_place')->label('Right place'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('file_name')->label('File')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('folder')->label('Folder')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rule')->label('Rule')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('right_place')->label('Right place')->boolean(),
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
