<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MainCategoryResource\Pages;
use App\Models\MainCategory;
use App\Models\Type;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MainCategoryResource extends Resource
{
    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 10;

    protected static ?string $model = MainCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        $parent_list =  collect(\DB::select('WITH RECURSIVE generation AS (
    SELECT id, name,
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

SELECT name, id,
     generation_number
FROM generation where generation_number <2 ;'));



        /*protected $fillable = ['name','type_id',
        'nav_en_title','cover_en_title','cover_en_desc','cover_img','cover_en_link_name',
        'nav_mm_title','cover_mm_title','cover_mm_desc','cover_mm_link_name','slug','parent_id','published'];*/
        return $form
            ->schema([

                TextInput::make('name'),

                Select::make('type_id')->label('Choose Type')->required()->options(Type::all()->pluck('name', 'id')),
                TextInput::make('nav_en_title')->label('Main Nav Text In EN')->required(),
                TextInput::make('nav_mm_title')->label('Main Nav Text In MM'),

                TextInput::make('cover_en_title')->label('Cover Title in En'),
                TextInput::make('cover_mm_title')->label('Cover Title in MM'),

                TextInput::make('sub_cover_en_title')->label('Sub Title in En'),
                TextInput::make('sub_cover_mm_title')->label('Sub Title in MM'),

                Textarea::make('cover_en_desc')->label('Cover Description in En')->rows(5)
                    ->cols(10),
                Textarea::make('cover_mm_desc')->label('Cover Description in MM')->rows(5)
                    ->cols(10),

                TextInput::make('cover_en_link_name')->label('Cover Link Title in En'),
                TextInput::make('cover_mm_link_name')->label('Cover Link Title in MM'),
                FileUpload::make('cover_img'),

                TextInput::make('slug')->required(),
                Checkbox::make('published'),
                Checkbox::make('is_child')
                    ->live(),
                Select::make('parent_id')
                    ->options($parent_list->pluck('name','id')->toArray())
                    ->required(fn(Get $get) => $get('is_child') === true )
                    ->visible(fn (GET $get) => $get('is_child') === true),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('slug')->searchable(),
                TextColumn::make('parent.name')->searchable(),
                ImageColumn::make('cover_img'),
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

        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMainCategories::route('/'),
            'create' => Pages\CreateMainCategory::route('/create'),
            'edit'   => Pages\EditMainCategory::route('/{record}/edit'),
        ];
    }
}
