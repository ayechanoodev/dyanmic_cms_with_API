<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PracticalResource\Pages;
use App\Filament\Resources\PracticalResource\RelationManagers;
use App\Models\MainCategory;
use App\Models\Practical;
use App\Models\Type;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;

class PracticalResource extends Resource
{
    protected static ?string $navigationGroup = 'Pages';
    protected static ?string $model = Practical::class;
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('en_title')
                    ->label('Title in EN ')->required(),
                TextInput::make('mm_title')
                    ->label('Title in MM'),
                TextInput::make('en_desc')
                    ->label('Short Description in EN')->required(),

                TextInput::make('mm_desc')
                    ->label('Short Description in MM'),

                FileUpload::make('cover_img')->columnSpan(1)->required(),

                Checkbox::make('link_exist')->label('add link?')->live(),
                TextInput::make('link_en_name')->label('Text in EM')->visible(fn(Forms\Get $get) => $get('link_exist') )->required(fn(Forms\Get $get) => $get('link_exist')),
                TextInput::make('link_mm_name')->label('Text in MM')->visible(fn(Forms\Get $get) => $get('link_exist') ),

                Select::make('goto')
                    ->label('Choose Redirect Link')
                    ->options(MainCategory::all()->pluck('name', 'id'))
                    ->visible(fn(Forms\Get $get) => $get('link_exist') )
                    ->required(fn(Forms\Get $get) => $get('link_exist') ),


                Select::make('main_category_id')
                    ->options(MainCategory::all()->pluck('name', 'id'))
                    ->required(),



            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('en_title')->label('name'),
                Tables\Columns\TextColumn::make('cover_img')->label('Thumbnail'),
                Tables\Columns\TextColumn::make('category.name'),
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
