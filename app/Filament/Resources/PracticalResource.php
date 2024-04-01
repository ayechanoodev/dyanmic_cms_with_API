<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PracticalResource\Pages;
use App\Filament\Resources\PracticalResource\RelationManagers;
use App\Models\MainCategory;
use App\Models\Practical;
use App\Models\Type;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PracticalResource extends Resource
{
    protected static ?string $model = Practical::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Forms\Components\Select::make('type_id')
                    ->options()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPracticals::route('/'),
            'create' => Pages\CreatePractical::route('/create'),
            'edit' => Pages\EditPractical::route('/{record}/edit'),
        ];
    }
}
