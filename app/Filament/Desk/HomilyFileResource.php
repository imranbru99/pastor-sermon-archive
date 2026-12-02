<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HomilyFileResource\Pages;
use App\Models\HomilyFile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomilyFileResource extends Resource
{
    protected static ?string $model = HomilyFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Archive';

    protected static ?string $modelLabel = 'Pastor Sermon Archive';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sermon_title')->label('Title')->required()->maxLength(180),
                Forms\Components\DatePicker::make('preached_on')->label('Date'),
                Forms\Components\TextInput::make('scripture')->label('Text')->required()->maxLength(180),
                Forms\Components\TextInput::make('series_name')->label('Series')->required()->maxLength(180),
                Forms\Components\TextInput::make('file_name')->label('Manuscript file')->required()->maxLength(180),
                Forms\Components\Toggle::make('guest')->label('Guest preacher'),
                Forms\Components\Textarea::make('abstract')->label('Abstract')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sermon_title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('preached_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('scripture')->label('Text')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('series_name')->label('Series')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('file_name')->label('Manuscript file')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('guest')->label('Guest preacher')->boolean(),
                Tables\Columns\TextColumn::make('abstract')->label('Abstract')->limit(40)->toggleable(),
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
