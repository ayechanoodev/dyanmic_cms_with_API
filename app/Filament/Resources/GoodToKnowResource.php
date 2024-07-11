<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GoodToKnowResource\Pages;
use App\Models\GoodToKnow;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Tiptap\Core\Schema;

class GoodToKnowResource extends Resource
{
    protected static ?string $model = GoodToKnow::class;

    protected static ?string $navigationGroup = 'Blog Management';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Cover Title')->schema([

                    Forms\Components\TextInput::make('cover_title_en')
                        ->required()
                        ->label('Cover Title in EN')
                        ->live(onBlur: true)
                        ->maxLength(255)
                        ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    Forms\Components\TextInput::make('cover_title_mm')
                        ->maxLength(255)
                        ->label('Cover Title in MM')
                        ->default(null),
                    Forms\Components\TextInput::make('main_title_en')
                        ->required()
                        ->label('Sub Title in EN')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('main_title_mm')
                        ->maxLength(255)
                        ->label('Sub Title in MM')
                        ->default(null),
                    Forms\Components\TextInput::make('slug')
                        ->dehydrated()
                        ->required()
                        ->maxLength(255)
                        ->unique(GoodToKnow::class, 'slug', ignoreRecord: true),

                ])->columns(3),
                Section::make('Image and public status')->schema([
                    Forms\Components\FileUpload::make('image')
                        ->image(),
                    Forms\Components\Toggle::make('is_active')->label('Active Status'),
                ]),
                Section::make('Description')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Section::make('For Cover')
                            ->collapsed()
                            ->collapsible()
                            ->schema([
                            Forms\Components\RichEditor::make('cover_desc_en')
                                ->required()
                                ->label('Cover Description in EN')
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('cover_desc_mm')
                                ->label('Cover Description in MM')
                                ->columnSpanFull(),
                        ]),

                        Section::make('For Detail')
                            ->collapsed()
                            ->collapsible()
                                ->schema([
                                    Forms\Components\RichEditor::make('main_desc_en')
                                        ->required()
                                        ->label('Main Description in EN')
                                        ->columnSpanFull(),
                                    Forms\Components\RichEditor::make('main_desc_mm')
                                        ->label('Main Description in MM')
                                        ->columnSpanFull(),
                                ])


                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('cover_title_en')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('cover_title_mm')
                    ->searchable()
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('main_title_en')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('main_title_mm')
                    ->searchable()
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index'  => Pages\ListGoodToKnows::route('/'),
            'create' => Pages\CreateGoodToKnow::route('/create'),
            'edit'   => Pages\EditGoodToKnow::route('/{record}/edit'),
        ];
    }
}
