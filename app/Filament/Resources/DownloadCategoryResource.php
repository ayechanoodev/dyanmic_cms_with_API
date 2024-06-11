<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadCategoryResource\Pages;
use App\Models\DownloadCategory;
use Filament\Forms;
use Filament\Forms\Components\Component;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DownloadCategoryResource extends Resource
{
    protected static ?string $model = DownloadCategory::class;

    protected static ?string $navigationGroup = 'Download Center';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([

                        Forms\Components\TextInput::make('title_en')
                            ->required()
                            ->label('Title In En')
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        Forms\Components\TextInput::make('title_mm')
                            ->maxLength(255)
                            ->label('Title In Mm')
                            ->default(null),
                        Forms\Components\Textarea::make('desc_en')
                            ->label('Description In En')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('desc_mm')
                            ->label('Description In Mm')
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('brochures')
                            ->schema([
                                Forms\Components\TextInput::make('title_en')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('title_mm')
                                    ->maxLength(255),
                                Forms\Components\FileUpload::make('image')
                                    ->image(),
                                Forms\Components\FileUpload::make('download_file')
                                    ->directory('download_category')
                                // ->acceptedF  ileTypes(['application/pdf'])
                                ,
                                Forms\Components\Select::make('download_category_id')
                                    // ->relationship(name: 'category', titleAttribute: 'title_en'),
                            ])
                          
                            ->hidden(fn (Forms\Get $get) => $get('parent_id') === null)
                            ->columns(2)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpan(2),
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Associations')
                            ->schema([
                                Forms\Components\TextInput::make('slug')
                                    ->disabled()
                                    ->dehydrated()
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(DownloadCategory::class, 'slug', ignoreRecord: true),
                                Forms\Components\Select::make('parent_id')
                                    ->relationship('parent', 'title_en')
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('image_hidden', $state === null))
                                    ->default(null),
                                Forms\Components\FileUpload::make('image')
                                    ->hidden(fn (Forms\Get $get) => $get('parent_id') === null)
                                    ->image(),

                            ]),
                        Forms\Components\Section::make('Meta Data')
                            ->schema([
                                Forms\Components\Placeholder::make('created_at')
                                    ->label('Created At')
                                    ->content(fn (Model $record): ?string => $record?->created_at?->diffForHumans()),
                                Forms\Components\Placeholder::make('updated_at')
                                    ->label('UPdated At')
                                    ->content(fn (Model $record): ?string => $record?->created_at?->diffForHumans()),
                            ])->columns(2)->hiddenOn('create'),
                    ]),

            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('title_mm')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('parent.title_en')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index'  => Pages\ListDownloadCategories::route('/'),
            'create' => Pages\CreateDownloadCategory::route('/create'),
            'edit'   => Pages\EditDownloadCategory::route('/{record}/edit'),
        ];
    }
}
