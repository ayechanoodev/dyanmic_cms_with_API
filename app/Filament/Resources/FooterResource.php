<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterResource\Pages;
use App\Filament\Resources\FooterResource\RelationManagers;
use Livewire\Component as Livewire;
use App\Models\Field;
use App\Models\Footer;
use App\Models\MainCategory;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use Filament\Infolists\Components\RepeatableEntry;

class FooterResource extends Resource
{
    protected static ?string $model = Footer::class;

    protected static ?string $navigationGroup = 'Site Settings';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Radio::make('type')
                    ->options([
                        1 => 'Image Section',
                        2 => 'Category List',
                    ])
                    ->default(1)
                    ->live(),
                Section::make('')->schema(function(Get $get){
                    if($get('type') == 2){
                        return [
                            TextInput::make('title_en'),
                            TextInput::make('title_mm'),
                            Forms\Components\RichEditor::make('desc_en')->label('description in EN'),
                            Forms\Components\RichEditor::make('desc_mm')->label('description in MM'),
                        ];
                    }
                    return [];
                })->visible(fn(Get $get) => $get('type') == 2),

                Grid::make(2)
                    ->label('i am here')
                    ->schema(function (Get $get , Livewire $livewire) :array {
                        $list['1'] = [];
                        $list['2'] = [];
                        $list['default'] = [];
                        if($get('type') == 1){

//                            $set('type',  1);
                            $item = Section::make('Image Section')
                                ->schema([

                                    TextInput::make('detail.f1.title_en')->label('Title in EN'),
                                    TextInput::make('detail.f1.title_mm')->label('Title in MM'),
                                    Textarea::make('detail.f1.desc_en')->label('Description in EN'),
                                    Textarea::make('detail.f1.desc_mm')->label('Description in MM'),
                                    FileUpload::make('detail.f1.image')->label('Choose Background Image'),
                                    Radio::make('detail.f1.action_link_exist')
                                        ->label('Use internal?')
                                        ->boolean()
                                        ->default(false)
                                        ->live(),

                                    Grid::make(2)
                                        ->label('i am here')
                                        ->schema(function (Get $get, Forms\Set $set) :array {

                                            if($get('detail.f1.action_link_exist') == true){
                                                return [
                                                    Select::make('detail.f1.link')
                                                        ->options(MainCategory::get()->pluck('slug', 'id'))
                                                ];
                                            }else{
                                                return [
                                                    TextInput::make('detail.f1.link')
                                                ];
                                            }


                                        })
                                ])->columns(2);
                            array_push($list['1'], $item);
                        return $list[1];

                        }else{

                            $i = 1;

                            while ($i != 5){

                                $item = Section::make('Item'.$i)
                                    ->schema([
                                        FileUpload::make('detail.f'.$i.'.image')->label('Image'),
                                        TextInput::make('detail.f'.$i.'.title_en')->label('Title in EN'),
                                        TextInput::make('detail.f'.$i.'.title_mm')->label('Title in MM'),
                                        Textarea::make('detail.f'.$i.'.desc_en')->label('Description in EN'),
                                        Textarea::make('detail.f'.$i.'.desc_mm')->label('Description in MM'),
                                        Select::make('detail.f'.$i.'.link')->label('Choose Slug')
                                            ->options(MainCategory::get()->pluck('slug', 'id'))
                                    ])->columns(2);
                                $i++;
                                array_push($list['2'], $item);

                            }
                            return $list[2];
                        }

                        return  $list;

                    })


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(function($state){
                       return config('helper.footer_type.'.$state);
                    })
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
            'index' => Pages\ListFooters::route('/'),
            'create' => Pages\CreateFooter::route('/create'),
            'edit' => Pages\EditFooter::route('/{record}/edit'),
        ];
    }
}
