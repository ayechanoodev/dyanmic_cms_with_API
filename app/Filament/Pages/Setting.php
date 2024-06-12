<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Faker\Provider\ar_EG\Text;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;
use Tabs\Tab;

class Setting extends Page implements HasForms
{
    use InteractsWithForms;

    public ?array $data = []; 

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.setting';

    public function mount(): void 
    {
        $siteSetting = SiteSetting::first();
        if ($siteSetting) {
            $this->form->fill([
                'phone' => $siteSetting->phone,
                'facebook' => $siteSetting->facebook,
                'youtube' => $siteSetting->youtube,
                'email' => $siteSetting->email,
                'privacy_policy_en' => $siteSetting->privacy_policy_en,
                'privacy_policy_mm' => $siteSetting->privacy_policy_mm,
            ]);
        }
    }
 
    public function form(Form $form): Form
    {
        return $form
        // ['privacy_policy_en','privacy_policy_mm','phone','facebook','youtube','email']
            ->schema([

                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('Gernal')
                            ->schema([
                                TextInput::make('phone')
                                ->tel(),
                                TextInput::make('facebook')
                                ->url(),
                                TextInput::make('youtube')
                                ->url(),
                                TextInput::make('email')
                                ->email(),
                            ]),
                        Tabs\Tab::make('Contact Us')
                            ->schema([
                                Section::make()
                                    ->description('Settings for contact us page.')
                                    ->schema([
                                        Group::make()
                                        ->schema([
                                            TextInput::make('banner_title_en'),
                                            TextInput::make('banner_title_mm'),
                                            RichEditor::make('banner_desc_en')->columnSpanFull()->toolbarButtons([]),
                                            RichEditor::make('banner_desc_mm')->columnSpanFull()->toolbarButtons([]),
                                        ])->columnSpanFull(),
                                        Group::make()
                                            ->schema([
                                                Section::make([
                                                    TextInput::make('quote_title_en'),
                                                    TextInput::make('quote_title_mm'),
                                                    TextInput::make('quote_short_desc_en'),
                                                    TextInput::make('quote_short_desc_mm'),
                                                    TextInput::make('quote_desc_en'),
                                                    TextInput::make('quote_desc_mm'),
                                                    TextInput::make('quote_action'),
                                                    FileUpload::make('quote_image')
                                                ])->description('data of quote'),
                                                Section::make([
                                                    TextInput::make('goodToKnow_title_en'),
                                                    TextInput::make('goodToKnow_title_mm'),
                                                    TextInput::make('goodToKnow_short_desc_en'),
                                                    TextInput::make('goodToKnow_short_desc_mm'),
                                                    TextInput::make('goodToKnow_desc_en'),
                                                    TextInput::make('goodToKnow_desc_mm'),
                                                    TextInput::make('goodToKnow_action'),
                                                    FileUpload::make('goodToKnow_image')
                                                ])->description('data of good to know'),
                                            ])->columnSpanFull()
                                    ])->columns(2)->columnSpan(2),
                                Section::make('Call to Actions')
                                    ->schema([
                                       TextInput::make('call_to_action_link')
                                    ])->columnSpan(1)
                            ])->columns(3),
                        Tabs\Tab::make('Privacy and Policy')
                            ->schema([
                                RichEditor::make('privacy_policy_en')
                                    ->label('Privacy and Policy in English')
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
                                    ])
                                    ,
                                RichEditor::make('privacy_policy_mm')
                                    ->label('Privacy and Policy in Myanmar')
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
                            ])->columns(2),
                        ]),
               
                
               

                
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public function save()
    {
        try {
            $data = $this->form->getState();
            $attributes = [
                'phone' => $data['phone'],
                'facebook' => $data['facebook'],
                'youtube' => $data['youtube'],
                'email' => $data['email'],
                'privacy_policy_en' => $data['privacy_policy_en'],
                'privacy_policy_mm' => $data['privacy_policy_mm'],
            ];
            SiteSetting::updateOrCreate(['id' => 1], $attributes);

    
        } catch (Halt $exception) {
            return $exception;
        }

        Notification::make() 
            ->success()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->send();
    }
}
