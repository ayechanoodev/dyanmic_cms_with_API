<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Field;
use App\Models\MainCategory;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Database\Eloquent\Model;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?int $navigationSort = 9;

    protected static ?string $navigationGroup = 'Product Settings';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function styles(): void {}

    public static function form(Form $form): Form
    {
        $main_list =  collect(\DB::select('WITH RECURSIVE generation AS (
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

FROM generation where generation_number = 2 ;'));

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
 where generation_number = 2 ;'));


        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name'),

                        Select::make('application')
                            ->multiple()
                            ->options( $cate->groupBy('parent_name')->map->pluck('name', 'id')),

                        Select::make('main_category_id')->label('Choose Category')
                            ->options(
                                $cate->groupBy('parent_name')->map->pluck('name', 'id')
                            )
                            ->getOptionLabelFromRecordUsing(fn (Model $record) => dd($record))
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Select $component) => $component->getContainer()->getComponent('dynamicProductFields')->getChildComponentContainer()->fill()),

                        Grid::make(2)
                            ->label('i am here')
                            ->schema(function (Get $get): array {
                                $parent_cat = MainCategory::where('id', $get('main_category_id'))->first();

                                if ($parent_cat) {
                                    $fields = Field::with('category')->where('main_category_id', $parent_cat->parent_id)
                                        ->get();

                                    $list[$parent_cat->name] = [];
                                    $list['default'] = [];

                                    foreach ($fields as $field) {
                                        $item =
                                            TextInput::make("field.{$field->id}")
                                                ->label($field->name)->required();
                                        $list[$parent_cat->name][] = $item;
                                    }

                                    return $list[$parent_cat->name];
                                } else {
                                    return [];
                                }
                            })->key('dynamicProductFields'),

                    ])->columnSpan(2),

                Section::make()
                    ->schema([
                        FileUpload::make('image')->label('Upload Image'),
                        FileUpload::make('brouchure_pdf')->label('Upload Brouchure using PDF')
                            ->directory('brouchures')
                            ->acceptedFileTypes(['application/pdf'])
                            ->downloadable(),
                        //                        Textarea::make('cover_desc')->rows(3)
                    ])->columnSpan(1),

                Grid::make()
                    ->schema([
                        Tabs::make('general_info')
                            ->tabs([
                                Tabs\Tab::make('Description')
                                    ->schema([
                                        RichEditor::make('overview')->hiddenLabel()
                                            ->toolbarButtons([
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'h2',
                                                'h3',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'underline',
                                                'undo',
                                            ]),
                                    ]),
                                Tabs\Tab::make('Cover Information')
                                    ->schema([
                                        RichEditor::make('cover_title_en')->label('Cover Title in En')
                                            ->toolbarButtons([
                                                'h2',
                                                'h3',
                                            ]),
                                        RichEditor::make('cover_title_mm')->label('Cover Title in ')
                                            ->toolbarButtons([
                                                'h2',
                                                'h3',
                                            ]),
                                        Textarea::make('cover_desc_en')->label('Cover Description in En')->rows(5)
                                            ->cols(10),
                                        Textarea::make('cover_desc_mm')->label('Cover Description in MM')->rows(5)
                                            ->cols(10),
                                        FileUpload::make('cover_img'),

                                    ])->columns(2),

                                /*Tabs\Tab::make('Specifications')
                                    ->schema([
                                        TiptapEditor::make('specification')
                                            ->profile('default')
                                            ->required()
                                            ->disableFloatingMenus()
                                            ->disableBubbleMenus()
                                            ->extraInputAttributes(['style' => 'min-height: 12rem;']),

                                    ]),

                                Tabs\Tab::make('Features')
                                    ->schema([
                                        RichEditor::make('features')->hiddenLabel()->toolbarButtons([
                                            'blockquote',
                                            'bold',
                                            'bulletList',
                                            'h2',
                                            'h3',
                                            'italic',
                                            'link',
                                            'orderedList',
                                            'redo',
                                            'strike',
                                            'underline',
                                            'undo',
                                        ])
                                    ]),*/

                            ]),
                    ])->columns(1),

            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\CheckboxColumn::make('is_popular'),
                TextColumn::make('category.name'),
                ImageColumn::make('image'),
                TextColumn::make('applications')
                    ->getStateUsing(function (Model $record) {
                        foreach ($record->applications as $k => $app) {
                            $string = $app->maincategory->name;
                            if ($k !== count($record->applications) - 1) {
                                $string .= ',';
                            }
                        }

                        return $string;
                    }),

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
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
