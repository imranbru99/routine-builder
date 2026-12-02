<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RoutineStepResource\Pages;
use App\Models\RoutineStep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoutineStepResource extends Resource
{
    protected static ?string $model = RoutineStep::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Routine';

    protected static ?string $modelLabel = 'Routine Builder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('routine')->label('Routine')->options(['morning' => 'Morning', 'evening' => 'Evening'])->required(),
                Forms\Components\TextInput::make('step_no')->label('Step')->numeric(),
                Forms\Components\TextInput::make('step')->label('Step')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('routine')->label('Routine')->badge()->searchable(),
                Tables\Columns\TextColumn::make('step_no')->label('Step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('step')->label('Step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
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
