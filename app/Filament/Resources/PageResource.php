<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Forms\Components\ChildCategoryList;
use App\Forms\Components\FooterVerticalCard;
use App\Forms\Components\ProductPageFormComponent;
use App\Models\Footer;
use App\Models\Footerdetail;
use App\Models\MainCategory;
use App\Models\Page;
use App\Models\Type;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Wizard;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type_id')
                    ->options(Type::all()->pluck('name', 'id'))->live(),
                Forms\Components\Section::make(fn(Forms\Get $get) => !is_null(Type::find($get('type_id'))) ? Type::find($get('type_id'))->name.' New Form' : '' )
                    ->schema(function( Forms\Get $get){
                        $parent_id = $get('type_id');
                       if($parent_id == 1){
                           return [
                               Wizard::make([

                                   Wizard\Step::make('Page Information')
                                       ->schema([
                                           Components\TextInput::make('title_en')->label('Title in EN'),
                                           Components\TextInput::make('title_mm')->label('Title in MM'),
                                           Components\Textarea::make('desc_en')->label('Description in EN'),
                                           Components\Textarea::make('desc_mm')->label('Description in MM'),
                                           Components\Select::make('main_category_id')
                                               ->label('Category')
                                            ->options(function(Forms\Get $get) {
                                                $type = $get('type_id');
                                                return MainCategory::where('type_id', $type)->get()->pluck('name', 'id');
                                            })->live(),
                                           ChildCategoryList::make('Child Category Include')
                                               ->label('Child Category Includes')
                                            ->items(function(Forms\Get $get){
                                                $parent_id = $get('main_category_id');
                                                if(is_null($parent_id)){
                                                    return [];
                                                }
                                                return MainCategory::where('parent_id', $parent_id)->get()->pluck('name','id')->toArray();

                                            })

                                       ]),
                                   Wizard\Step::make('Banner')
                                       ->schema(function(Forms\Get $get){
                                           $i = 1;
                                           $menu = [];
                                           while ($i != 5){
                                               $item = Components\Section::make('Banner No'.$i)
                                                   ->schema([
                                                       Components\TextInput::make("banners.{$i}.title_en"),
                                                       Components\TextInput::make("banners.{$i}.title_mm"),
                                                       Components\TextInput::make("banners.{$i}.desc_en"),
                                                       Components\TextInput::make("banners.{$i}.desc_mm"),
                                                       Components\FileUpload::make("banners.{$i}.image")
                                                   ])
                                                   ->columns(2);
                                               array_push($menu,$item);
                                               $i++;
                                           }
                                           return $menu;
                                       }),
                                   Wizard\Step::make('Footer')
                                       ->schema([
                                           Components\Section::make('')
                                               ->schema([
                                                   Components\Select::make('footer_id')
                                                       ->options(Footer::get()->pluck('title', 'id'))
                                                       ->live()->columnSpanFull(),

                                                   FooterVerticalCard::make('')
                                                       ->items(function(Forms\Get $get){
                                                           $footer_id = $get('footer_id');

                                                           if(is_null($footer_id)){
                                                               return null;
                                                           }
                                                           return  Footerdetail::where('footer_id', $footer_id)->get()->map(function($record){
                                                               return [
                                                                   'title' => $record->title,
                                                                   'image' => $record->image,
                                                                   'desc' => $record->desc,
                                                                   'action_link_exist' => $record->action_link_exist,
                                                                   'acton_link_type' => $record->action_link_type,
                                                                   'slug' => $record->action_link,
                                                               ];

                                                           });


                                                       })->columnSpanFull()
                                               ])->columns(3)
                                       ])

                               ])
                           ];
                       }
                       return [];
                    })
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type.name'),
                Tables\Columns\TextColumn::make('maincategory.name'),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
