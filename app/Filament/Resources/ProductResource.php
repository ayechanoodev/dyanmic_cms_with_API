<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Product;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\MainCategory;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Illuminate\Mail\Mailables\Content;
use Filament\Forms\Components\KeyValue;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\MarkdownEditor;
use App\Filament\Resources\ProductResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProductResource\RelationManagers;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name'),

                Select::make('category_id')->label('Choose Category')->options(
                    ['1' => 'Fire',
                    '2' => 'Flue']
                )
                ->searchable()
                ->required(),
                TagsInput::make('application')->label('Application')
                ->suggestions([
                    'Argiculture',
                    'Automotive',
                    'Construction',
                    'Defense',
                    'Fire pumps',
                    'Marine',
                ])
                ->required(),
                TagsInput::make('segmentation')->label('Segmentation')
                ->suggestions([
                    'Argiculture',
                    'Data Center',
                    'Healthcare',
                    'Oil & Gas',
                    'Fire Utility',
                    'Telecom/IT',
                ])
                ->required(),
                FileUpload::make('image')
                ->panelAspectRatio('2.5:1'),
                MarkdownEditor::make('overview')->label('Overview'),
                RichEditor::make('specification')->toolbarButtons([

                    'blockquote',
                    'bold',
                    'h2',
                    'h3',
                    'undo',
                ])->label('Specification'),

                RichEditor::make('feature')->toolbarButtons([

                    'blockquote',
                    'bold',
                    'h2',
                    'h3',
                    'undo',
                ])->label('Feature'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->searchable(),

                TextColumn::make('category.name'),
                ImageColumn::make('image'),
                TextColumn::make('application'),
                TextColumn::make('segmentation'),
                TextColumn::make('overview')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
