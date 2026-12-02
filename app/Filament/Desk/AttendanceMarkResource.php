<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AttendanceMarkResource\Pages;
use App\Models\AttendanceMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AttendanceMarkResource extends Resource
{
    protected static ?string $model = AttendanceMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Attendance';

    protected static ?string $modelLabel = 'Attendance Simple';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Toggle::make('present')->label('Present'),
                Forms\Components\Toggle::make('late')->label('Late'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('present')->label('Present')->boolean(),
                Tables\Columns\IconColumn::make('late')->label('Late')->boolean(),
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
