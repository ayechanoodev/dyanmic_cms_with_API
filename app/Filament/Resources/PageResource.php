<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Forms\Components\ChildCategoryList;
use App\Forms\Components\FooterVerticalCard;
use App\Models\Footer;
use App\Models\Footerdetail;
use App\Models\MainCategory;
use App\Models\Page;
use App\Models\Type;
use Filament\Forms;
use Filament\Forms\Components;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use FilamentTiptapEditor\TiptapEditor;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Components\Select::make('type_id')
                ->options(Type::all()->pluck('name', 'id'))->live(),
            Components\Section::make('Fill the information')
                ->schema(function () {
                    return [
                        Wizard::make([
                            Wizard\Step::make('Step1')
                                ->schema([
                                    Components\TextInput::make('title_en')->label('Title in EN'),
                                    Components\TextInput::make('title_mm')->label('Title in MM'),
                                    TiptapEditor::make('desc_en')
                                        ->profile('default')
                                        ->disableFloatingMenus()
                                        ->disableBubbleMenus()
                                        ->label('Description in English'),
                                    TiptapEditor::make('desc_mm')
                                        ->profile('default')
                                        ->disableFloatingMenus()
                                        ->disableBubbleMenus()
                                        ->label('Description in MM'),
                                    Components\Grid::make()->schema([
                                    Components\Select::make('main_category_id')
                                        ->label('Category')
                                        ->options(function (Forms\Get $get) {
                                            $type = $get('type_id');

                                            return MainCategory::where('type_id', $type)->get()->pluck('name', 'id');
                                        })->live(),


                                       ChildCategoryList::make('Child Category Include')
                                           ->label('Child Category Includes')
                                           ->items(function (Forms\Get $get) {
                                               $parent_id = $get('main_category_id');
                                               if (is_null($parent_id)) {
                                                   return [];
                                               }

                                               return MainCategory::where('parent_id', $parent_id)->get()->pluck('name', 'id')->toArray();
                                           }),
                                       Components\Select::make('card_style')
                                           ->options(array_flip(config('helper.card_style')))
                                           ->requiredWith('main_category_id')
                                           ->visible(function (Forms\Get $get) {
                                               if (is_null($get('main_category_id'))) {
                                                   return false;
                                               } else {
                                                   $cat = MainCategory::find($get('main_category_id'));
                                                   if (count($cat->children) > 0) {
                                                       return true;
                                                   } else {
                                                       return true;
                                                   }
                                               }
                                           }),

                                       Components\Select::make('card_image_style')
                                           ->options(array_flip(config('helper.card_image')))
                                           ->requiredWith('main_category_id')
                                           ->visible(function (Forms\Get $get) {
                                               if (is_null($get('main_category_id'))) {
                                                   return false;
                                               } else {
                                                   $cat = MainCategory::find($get('main_category_id'));
                                                   if (count($cat->children) > 0) {
                                                       return true;
                                                   } else {
                                                       return true;
                                                   }
                                               }
                                           }),

                                       Components\Checkbox::make('direct_products')
                                           ->label('Show Product list')
                                           ->visible(function (Forms\Get $get) {
                                               if (is_null($get('main_category_id'))) {
                                                   return false;
                                               } else {
                                                   $cat = MainCategory::find($get('main_category_id'));
                                                   if (count($cat->children) > 0) {
                                                       return true;
                                                   } else {
                                                       return true;
                                                   }
                                               }
                                           }),
                                   ]),

                                    Components\Grid::make()->schema([
                                        Components\Select::make('technologies')
                                            ->multiple()
                                            ->options(function (Forms\Get $get) {

                                                return MainCategory::where('type_id',4)->whereNull('parent_id')->get()->pluck('name', 'id');
                                            })
                                    ]),

                                    Components\Grid::make('Home Page Video Section')->schema([
                                        Components\TextInput::make('home_video_link')->label('Home Youtub Link'),
                                        Components\TextInput::make('website_en_direct_title')
                                            ->label('Website Title Section in En'),
                                        Components\TextInput::make('website_mm_direct_title')
                                            ->label('Website Title Section in MM'),
                                        Components\FileUpload::make('home_info_banner')->label('Info Banner'),
                                        Components\TextInput::make('home_info_page_link'),


                                    ]),
                                ]),
                            Wizard\Step::make('Step2')
                                ->schema([

                                    Components\Section::make('')
                                        ->schema(function () {
                                            $i = 1;
                                            $menu = [];
                                            while ($i !== 5) {
                                                $item = Components\Section::make('Banner No'.$i)
                                                    ->schema([
                                                        Components\TextInput::make("banners.{$i}.title_en"),
                                                        Components\TextInput::make("banners.{$i}.title_mm"),
                                                        Components\TextInput::make("banners.{$i}.desc_en"),
                                                        Components\TextInput::make("banners.{$i}.desc_mm"),
                                                        Components\FileUpload::make("banners.{$i}.image"),
                                                        Checkbox::make("banners.{$i}.action_exist")->label('Add Action Button')->live(),

                                                        Fieldset::make()->label('Action Setting')->schema([
                                                            TextInput::make("banners.{$i}.action_en")->label('Action Text in EN'),
                                                            TextInput::make("banners.{$i}.action_mm")->label('Action Text in MM'),
                                                            TextInput::make("banners.{$i}.slug")->label('Enter action link!')->columnSpanFull(),
                                                        ])->visible(fn (Get $get) => $get("banners.{$i}.action_exist")),
                                                    ])
                                                    ->columns(2);
                                                $menu[] = $item;
                                                $i++;
                                            }

                                            return $menu;
                                        }),
                                ]),
                            Wizard\Step::make('Step3')
                                ->schema([
                                    Components\Section::make('')
                                        ->schema([
                                            Components\Select::make('footer_id')
                                                ->options(Footer::get()->pluck('title', 'id'))
                                                ->live()->columnSpanFull(),

                                            FooterVerticalCard::make('')
                                                ->items(function (Forms\Get $get) {
                                                    $footer_id = $get('footer_id');

                                                    if (is_null($footer_id)) {
                                                        return;
                                                    }

                                                    return Footerdetail::where('footer_id', $footer_id)->get()->map(function ($record) {
                                                        return [
                                                            'title'             => $record->title,
                                                            'image'             => $record->image,
                                                            'desc'              => $record->desc,
                                                            'action_link_exist' => $record->action_link_exist,
                                                            'acton_link_type'   => $record->action_link_type,
                                                            'slug'              => $record->action_link,
                                                        ];
                                                    });
                                                })->columnSpanFull(),
                                        ])->columns(3),
                                ]),
                        ]),
                    ];
                }),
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
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
