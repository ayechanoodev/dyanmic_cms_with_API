<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;

class Setting extends Page implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.setting';

    protected static bool $shouldRegisterNavigation = false;

    public function mount(): void
    {
        $siteSetting = SiteSetting::first();
        if ($siteSetting) {
            $this->form->fill([
                'phone'             => $siteSetting->phone,
                'facebook'          => $siteSetting->facebook,
                'youtube'           => $siteSetting->youtube,
                'email'             => $siteSetting->email,
                'privacy_policy_en' => $siteSetting->privacy_policy_en,
                'privacy_policy_mm' => $siteSetting->privacy_policy_mm,

                'banner_title_en' => $siteSetting['banner_title_en'],
                'banner_title_mm' => $siteSetting['banner_title_mm'],
                'banner_desc_en'  => $siteSetting['banner_desc_en'],
                'banner_desc_mm'  => $siteSetting['banner_desc_mm'],
                'banner_action'   => $siteSetting['banner_action'],
                'banner_image'    => $siteSetting['banner_image'],


                'quote_title_en'      => $siteSetting['quote_title_en'],
                'quote_title_mm'      => $siteSetting['quote_title_mm'],
                'quote_short_desc_en' => $siteSetting['quote_short_desc_en'],
                'quote_short_desc_mm' => $siteSetting['quote_short_desc_mm'],
                'quote_desc_en'       => $siteSetting['quote_desc_en'],
                'quote_desc_mm'       => $siteSetting['quote_desc_mm'],
                'quote_action'        => $siteSetting['quote_action'],
                'quote_image'         => $siteSetting['quote_image'],

                'goodToKnow_title_en'      => $siteSetting['goodToKnow_title_en'],
                'goodToKnow_title_mm'      => $siteSetting['goodToKnow_title_mm'],
                'goodToKnow_short_desc_en' => $siteSetting['goodToKnow_short_desc_en'],
                'goodToKnow_short_desc_mm' => $siteSetting['goodToKnow_short_desc_mm'],
                'goodToKnow_desc_en'       => $siteSetting['goodToKnow_desc_en'],
                'goodToKnow_desc_mm'       => $siteSetting['goodToKnow_desc_mm'],
                'goodToKnow_action'        => $siteSetting['goodToKnow_action'],
                'goodToKnow_image'         => $siteSetting['goodToKnow_image'],

                'us_banner_image' => $siteSetting['us_banner_image'],
                'us_title_en'     => $siteSetting['us_title_en'],
                'us_desc_en'      => $siteSetting['us_desc_en'],
                'us_title_mm'     => $siteSetting['us_title_mm'],
                'us_desc_mm'      => $siteSetting['us_desc_mm'],
                'us_mvv'          => $siteSetting['us_mvv'], //need

                'us_first_contact_title_en' => $siteSetting['us_first_contact_title_en'],
                'us_first_contact_title_mm' => $siteSetting['us_first_contact_title_mm'],
                'us_first_contact_note_en'  => $siteSetting['us_first_contact_note_en'],
                'us_first_contact_note_mm'  => $siteSetting['us_first_contact_note_mm'],
                'us_first_contact_desc_en'  => $siteSetting['us_first_contact_desc_en'],
                'us_first_contact_desc_mm'  => $siteSetting['us_first_contact_desc_mm'],
                'us_first_contact_image'    => $siteSetting['us_first_contact_image'],

                'us_second_contact_title_en' => $siteSetting['us_second_contact_title_en'],
                'us_second_contact_title_mm' => $siteSetting['us_second_contact_title_mm'],
                'us_second_contact_note_en'  => $siteSetting['us_second_contact_note_en'],
                'us_second_contact_note_mm'  => $siteSetting['us_second_contact_note_mm'],
                'us_second_contact_desc_en'  => $siteSetting['us_second_contact_desc_en'],
                'us_second_contact_desc_mm'  => $siteSetting['us_second_contact_desc_mm'],
                'us_second_contact_image'    => $siteSetting['us_second_contact_image'],
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Tabs::make('Settings')
                    ->tabs([
                        /**
                         * General Information
                         */
                        Tabs\Tab::make('General Information')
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
                                            ])->columns(2)->columnSpanFull(),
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
                                                ])->columns(2)->description('data of quote'),
                                                Section::make([
                                                    TextInput::make('goodToKnow_title_en'),
                                                    TextInput::make('goodToKnow_title_mm'),
                                                    TextInput::make('goodToKnow_short_desc_en'),
                                                    TextInput::make('goodToKnow_short_desc_mm'),
                                                    TextInput::make('goodToKnow_desc_en'),
                                                    TextInput::make('goodToKnow_desc_mm'),
                                                    TextInput::make('goodToKnow_action'),
                                                ])->columns(2)->description('data of good to know'),
                                            ])->columnSpanFull(),
                                    ])->columns(2)->columnSpan(2),
                                Section::make('Call to Actions')
                                    ->schema([
                                        TextInput::make('banner_action'),
                                        FileUpload::make('banner_image'),
                                        FileUpload::make('quote_image'),
                                        FileUpload::make('goodToKnow_image'),
                                    ])->columnSpan(1),
                            ])->columns(3),
                        Tabs\Tab::make('About Us')
                            ->schema([
                                Section::make()
                                    ->description('Settings for about us page.')
                                    ->schema([
                                        Group::make()
                                            ->schema([
                                                TextInput::make('us_title_en')->label('About us Title in en'),
                                                TextInput::make('us_title_mm')->label('About us Title in mm'),
                                                RichEditor::make('us_desc_en')->columnSpanFull()->toolbarButtons([]),
                                                RichEditor::make('us_desc_mm')->columnSpanFull()->toolbarButtons([]),
                                                Repeater::make('us_mvv')
                                                    ->schema([
                                                        TextInput::make('title_en'),
                                                        TextInput::make('title_mm'),
                                                        TextInput::make('note_en'),
                                                        TextInput::make('note_mm'),
                                                        TextInput::make('desc_en')->columnSpanFull(),
                                                        TextInput::make('desc_mm')->columnSpanFull(),
                                                        FileUpload::make('icon')->avatar(),
                                                    ])
                                                    ->columns(2)
                                                    ->columnSpanFull()
                                                    ->deletable(false)
                                                    ->maxItems(3)
                                                    ->defaultItems(3),
                                            ])
                                            ->columns(2)
                                            ->columnSpanFull(),
                                        Group::make()
                                            ->schema([
                                                Section::make([
                                                    TextInput::make('us_first_contact_title_en'),
                                                    TextInput::make('us_first_contact_title_mm'),
                                                    TextInput::make('us_first_contact_note_en'),
                                                    TextInput::make('us_first_contact_note_mm'),
                                                    TextInput::make('us_first_contact_desc_en')->columnSpanFull(),
                                                    TextInput::make('us_first_contact_desc_mm')->columnSpanFull(),
                                                ])->columns(2)->description('Data of first contact'),
                                                Section::make([
                                                    TextInput::make('us_second_contact_title_en'),
                                                    TextInput::make('us_second_contact_title_mm'),
                                                    TextInput::make('us_second_contact_note_en'),
                                                    TextInput::make('us_second_contact_note_mm'),
                                                    TextInput::make('us_second_contact_desc_en')->columnSpanFull(),
                                                    TextInput::make('us_second_contact_desc_mm')->columnSpanFull(),
                                                ])->columns(2)->description('Data of second contact'),
                                            ])
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->columnSpan(2),
                                Section::make('Page Image')
                                    ->schema([
                                        FileUpload::make('us_banner_image')->label('About Us Banner'),
                                        FileUpload::make('us_first_contact_image')->label('HEALTH & SAFETY Photo'),
                                        FileUpload::make('us_second_contact_image')->label('ENVIRONMENT Photo'),
                                    ])
                                    ->columnSpan(1),
                            ])
                            ->columns(3),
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
                                    ]),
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

    public function save()
    {
        try {
            $data = $this->form->getState();
            $existingSettings = SiteSetting::firstOrNew(['id' => 1]);
            $attributes = [
                'phone'             => $data['phone'],
                'facebook'          => $data['facebook'],
                'youtube'           => $data['youtube'],
                'email'             => $data['email'],
                'privacy_policy_en' => $data['privacy_policy_en'],
                'privacy_policy_mm' => $data['privacy_policy_mm'],

                'banner_title_en' => $data['banner_title_en'],
                'banner_title_mm' => $data['banner_title_mm'],
                'banner_desc_en'  => $data['banner_desc_en'],
                'banner_desc_mm'  => $data['banner_desc_mm'],
                'banner_action'   => $data['banner_action'],
                'banner_image'    => $data['banner_image'],


                'quote_title_en'      => $data['quote_title_en'],
                'quote_title_mm'      => $data['quote_title_mm'],
                'quote_short_desc_en' => $data['quote_short_desc_en'],
                'quote_short_desc_mm' => $data['quote_short_desc_mm'],
                'quote_desc_en'       => $data['quote_desc_en'],
                'quote_desc_mm'       => $data['quote_desc_mm'],
                'quote_action'        => $data['quote_action'],
                'quote_image'         => $data['quote_image'],

                'goodToKnow_title_en'      => $data['goodToKnow_title_en'],
                'goodToKnow_title_mm'      => $data['goodToKnow_title_mm'],
                'goodToKnow_short_desc_en' => $data['goodToKnow_short_desc_en'],
                'goodToKnow_short_desc_mm' => $data['goodToKnow_short_desc_mm'],
                'goodToKnow_desc_en'       => $data['goodToKnow_desc_en'],
                'goodToKnow_desc_mm'       => $data['goodToKnow_desc_mm'],
                'goodToKnow_action'        => $data['goodToKnow_action'],
                'goodToKnow_image'         => $data['goodToKnow_image'],

                'us_title_en'                => $data['us_title_en'],
                'us_title_mm'                => $data['us_title_mm'],
                'us_desc_en'                 => $data['us_desc_en'],
                'us_desc_mm'                 => $data['us_desc_mm'],
                'us_mvv'                     => $data['us_mvv'],
                'us_first_contact_title_en'  => $data['us_first_contact_title_en'],
                'us_first_contact_title_mm'  => $data['us_first_contact_title_mm'],
                'us_first_contact_note_en'   => $data['us_first_contact_note_en'],
                'us_first_contact_note_mm'   => $data['us_first_contact_note_mm'],
                'us_first_contact_desc_en'   => $data['us_first_contact_desc_en'],
                'us_first_contact_desc_mm'   => $data['us_first_contact_desc_mm'],
                'us_first_contact_image'     => $data['us_first_contact_image'],
                'us_second_contact_title_en' => $data['us_second_contact_title_en'],
                'us_second_contact_title_mm' => $data['us_second_contact_title_mm'],
                'us_second_contact_note_en'  => $data['us_second_contact_note_en'],
                'us_second_contact_note_mm'  => $data['us_second_contact_note_mm'],
                'us_second_contact_desc_en'  => $data['us_second_contact_desc_en'],
                'us_second_contact_desc_mm'  => $data['us_second_contact_desc_mm'],
                'us_second_contact_image'    => $data['us_second_contact_image'],
            ];
            $attributes = array_merge($existingSettings->toArray(), $attributes);

            SiteSetting::updateOrCreate(['id' => 1], $attributes);
        } catch (Halt $exception) {
            return $exception;
        }

        Notification::make()
            ->success()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }
}
