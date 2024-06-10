<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadCategoryResource\Pages;
use App\Models\DownloadCategory;
use Filament\Forms;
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
                        Forms\Components\TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->maxLength(255)
                            ->unique(DownloadCategory::class, 'slug', ignoreRecord: true),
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
                            ->required()
                            ->label('Description In En')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('desc_mm')
                            ->label('Description In Mm')
                            ->columnSpanFull(),
                    ])->columnSpan(2),
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Associations')
                            ->schema([
                                Forms\Components\Select::make('parent_id')
                                    ->relationship('parent', 'title_en')
                                    ->default(null),
                                Forms\Components\FileUpload::make('image')
                                    ->image(),
                                Forms\Components\FileUpload::make('download_file')
                                    ->directory('download_category')
                                    ->openable()
                                    ->downloadable()
                                    // ->acceptedF  ileTypes(['application/pdf'])
                                    ->required(),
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
                    ->searchable(),
                Tables\Columns\TextColumn::make('title_mm')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('download_file')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent.title_en')
                    ->numeric()
                    ->sortable(),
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
