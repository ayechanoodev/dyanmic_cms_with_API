<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterResource\Pages;
use App\Models\Footer;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Livewire\Component as Livewire;

class FooterResource extends Resource
{
    protected static ?string $model = Footer::class;

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->required(),
                Radio::make('type')
                    ->options([
                        1 => 'Image Section',
                        2 => 'Category List',
                    ])
                    ->default(1)
                    ->live(),
                Section::make('')->schema(function (Get $get) {
                    \Log::info($get('type'));
                    if ($get('type') === 2) {
                        return [
                            TextInput::make('title_en'),
                            TextInput::make('title_mm'),
                            Forms\Components\RichEditor::make('desc_en')->label('description in EN'),
                            Forms\Components\RichEditor::make('desc_mm')->label('description in MM'),
                        ];
                    } else {
                        return [];
                    }
                })->visible(fn (Get $get) => $get('type') === 2),

                Grid::make(2)
                    ->label('i am here')
                    ->schema(function (Get $get, Livewire $livewire): array {
                        $list['1'] = [];
                        $list['2'] = [];
                        $list['default'] = [];
                        if ($get('type') == 1) {
                            //                            $set('type',  1);
                            $item = Section::make('Image Section')
                                ->schema([
                                    TextInput::make('detail.f1.title_en')->label('Title in EN'),
                                    TextInput::make('detail.f1.title_mm')->label('Title in MM'),
                                    Textarea::make('detail.f1.desc_en')->label('Description in EN'),
                                    Textarea::make('detail.f1.desc_mm')->label('Description in MM'),
                                    FileUpload::make('detail.f1.image')->label('Choose Background Image'),
                                    Checkbox::make('detail.f1.action_link_exist')->label('Add Action Link')->live(),
                                    //                                            adding action link with field set for link two
                                    Fieldset::make()->label('Setting')->schema([
                                        TextInput::make('detail.f1.action.title_en')->label('Action Text in EN'),
                                        TextInput::make('detail.f1.action.title_mm')->label('Action Text in MM'),
                                        Checkbox::make('detail.f1.action.is_external')->label('Is External Link')->live(),
                                        TextInput::make('detail.f1.action.link')
                                            ->label('Enter action URL link!')
                                            ->url()
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->visible(fn (Get $get) => $get('detail.f1.action_link_exist')),

                                ])->columns(2);
                            $list['1'][] = $item;

                            \Log::error($list);

                            return $list[1];
                        } else {
                            $i = 1;

                            while ($i !== 5) {
                                $item = Section::make('Item'.$i)
                                    ->schema([
                                        FileUpload::make('detail.f'.$i.'.image')->label('Image'),
                                        TextInput::make('detail.f'.$i.'.title_en')->label('Title in EN'),
                                        TextInput::make('detail.f'.$i.'.title_mm')->label('Title in MM'),
                                        Textarea::make('detail.f'.$i.'.desc_en')->label('Description in EN'),
                                        Textarea::make('detail.f'.$i.'.desc_mm')->label('Description in MM'),
                                        Checkbox::make('detail.f'.$i.'.action_link_exist')->label('Add Action Link')->live(),
                                        //                                            adding action link with field set for link two
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('detail.f'.$i.'.action.title_en')->label('Action Text in EN')->requiredIf('detail.f'.$i.'.action_link_exist', true),
                                            TextInput::make('detail.f'.$i.'.action.title_mm')->label('Action Text in MM')->requiredIf('detail.f'.$i.'.action_link_exist', true),
                                            Checkbox::make('detail.f'.$i.'.action.is_external')->label('Is External Link')->live(),
                                            TextInput::make('detail.f'.$i.'.action.link')->required()
                                                ->label('Enter action link!')
                                                ->url()
                                                ->requiredIf('detail.f'.$i.'.action_link_exist', true)
                                                ->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('detail.f'.$i.'.action_link_exist')),
                                    ]);
                                $i++;
                                $list['2'][] = $item;
                            }

                            return $list[2];
                        }

                        return $list;
                    }),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(fn ($state) => config('helper.footer_type.'.$state)),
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
            'index'  => Pages\ListFooters::route('/'),
            'create' => Pages\CreateFooter::route('/create'),
            'edit'   => Pages\EditFooter::route('/{record}/edit'),
        ];
    }
}
