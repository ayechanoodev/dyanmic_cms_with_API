<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PracticalResource\Pages;
use App\Models\MainCategory;
use App\Models\Practical;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PracticalResource extends Resource
{
    protected static ?string $navigationGroup = 'Product Settings';

    protected static ?string $model = Practical::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        $cate =  collect(\DB::select('WITH RECURSIVE generation AS (
    SELECT id, name ,
        parent_id,
        0 AS generation_number
    FROM main_categories
    WHERE parent_id IS NULL

UNION ALL

    SELECT child.id,child.name,
        child.parent_id,
        generation_number+1 AS generation_number
    FROM main_categories child
    JOIN generation g
      ON g.id = child.parent_id
)

SELECT  generation.*, m.name as parent_name
FROM generation
join main_categories m on m.id = generation.parent_id
join pages p on p.main_category_id = generation.id
 where generation_number = 2 ;'));
        return $form
            ->schema([

                TextInput::make('en_title')
                    ->label('Title in EN ')->required(),
                TextInput::make('mm_title')
                    ->label('Title in MM'),
                Forms\Components\Textarea::make('en_desc')
                    ->label('Short Description in EN')->required(),

                Forms\Components\Textarea::make('mm_desc')
                    ->label('Short Description in MM'),

                FileUpload::make('cover_img')->columnSpan(1)->required(),

//                Checkbox::make('link_exist')->label('add link?')->live(),
//                TextInput::make('link_en_name')->label('Text in EM')->visible(fn (Forms\Get $get) => $get('link_exist'))->required(fn (Forms\Get $get) => $get('link_exist')),
//                TextInput::make('link_mm_name')->label('Text in MM')->visible(fn (Forms\Get $get) => $get('link_exist')),

//                Select::make('goto')
//                    ->label('Choose Redirect Link')
//                    ->options(MainCategory::all()->pluck('name', 'id'))
//                    ->visible(fn (Forms\Get $get) => $get('link_exist'))
//                    ->required(fn (Forms\Get $get) => $get('link_exist')),

                Select::make('main_category_id')
                    ->label('Main Category')
                    ->options( $cate->groupBy('parent_name')->map->pluck('name', 'id'))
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
                Tables\Actions\DeleteAction::make(),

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
            'index'  => Pages\ListPracticals::route('/'),
            'create' => Pages\CreatePractical::route('/create'),
            'edit'   => Pages\EditPractical::route('/{record}/edit'),
        ];
    }
}
