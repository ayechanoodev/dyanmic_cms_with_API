<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadBrochureResource\Pages;
use App\Models\DownloadBrochure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DownloadBrochureResource extends Resource
{
    protected static ?string $model = DownloadBrochure::class;

    protected static ?string $navigationGroup = 'Download Center';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title_en')
                    ->label('Title in EN')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('title_mm')
                    ->label('Title in MM')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->image(),
                Forms\Components\FileUpload::make('download_file')
                    ->label('Upload File with PDF extension')
                    ->directory('download_category')
                    ->acceptedFileTypes(['application/pdf'])
                ,
                Forms\Components\Select::make('download_category_id')
                    ->label('Choose Category')
                    ->relationship(name: 'category', titleAttribute: 'title_en'),

            ]);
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
//                Tables\Columns\TextColumn::make('download_file')
//                    ->formatStateUsing(
//                        fn ($state, $record) => '<a href="'.Storage::url($record->download_file).'" download>Download File</a>'
//                    )
//                    ->html(),
                Tables\Columns\TextColumn::make('category.title_en')
                    ->limit(20)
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
            'index'  => Pages\ListDownloadBrochures::route('/'),
            'create' => Pages\CreateDownloadBrochure::route('/create'),
            'edit'   => Pages\EditDownloadBrochure::route('/{record}/edit'),
        ];
    }
}
