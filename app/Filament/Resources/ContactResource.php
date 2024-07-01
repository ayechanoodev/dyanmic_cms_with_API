<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationGroup = 'Blog Management';

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title_en')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('title_mm')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('address_en')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('address_mm')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->telRegex('/^(?:\+95|09)[-\s\.]?\d{1,3}[-\s\.]?\d{3}[-\s\.]?\d{4,6}$/')
                    ->required()
                    ->prefix('+95-')
                    ->maxLength(12),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                // Forms\Components\DateTimePicker::make('opening_time')
                //     ->required(),
                TextInput::make('opening_time')
                    ->placeholder('8AM – 5PM')
                    ->required(),
                Forms\Components\TextInput::make('link')
                    ->maxLength(255)
                    ->suffixIcon('heroicon-o-map-pin')
                    ->default(null),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->columnSpanFull(),
//                Forms\Components\Select::make('footer_id')
//                    ->relationship('footer', 'title_en')
//                    ->searchable()
//                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->sortable()
                    ->limit(10),
                Tables\Columns\TextColumn::make('title_mm')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(10),
                Tables\Columns\TextColumn::make('address_en')
                    ->searchable()
                    ->sortable()
                    ->limit(10),
                Tables\Columns\TextColumn::make('address_mm')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(10),
                Tables\Columns\TextColumn::make('phone')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('opening_time')
                    // ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('link')
                    ->searchable()
                    ->limit(10),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('footer.title_en')->limit(12)
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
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
            'index'  => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit'   => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
