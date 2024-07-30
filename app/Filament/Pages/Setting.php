<?php

namespace App\Filament\Pages;

use App\Forms\Components\FooterVerticalCard;
use App\Models\Banner;
use App\Models\Bannerdetail;
use App\Models\Footer;
use App\Models\Footerdetail;
use App\Models\GoodToKnow;
use App\Models\HomePage;
use App\Models\MainCategory;
use App\Models\SiteSetting;
use App\Models\Supportpage;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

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

        //        dd($siteSetting);
        $homepage = HomePage::with('banner')->first();
        $homeattr['home'] = [
            'banners' => [],
            'video'                    => [],
            'page'                     => [],
            'img'                      => [],
            'blog'                     => [],
            'prj'                      => [],
        ];

        $homeattr['support'] = [
            'banner'                    => [],
            'quote'                     => [],
            'gtoKnow'                      => [],

        ];


        $homeattr = $this->getHomePageRefill($homepage, $homeattr);

        $supportPage = Supportpage::first();
        $homeattr = $this->getSupportPageRefill($supportPage, $homeattr);;

        $refill = [
            'phone'             => $siteSetting->phone,
            'facebook'          => $siteSetting->facebook,
            'youtube'           => $siteSetting->youtube,
            'email'             => $siteSetting->email,
            'privacy_policy_en' => $siteSetting->privacy_policy_en,
            'privacy_policy_mm' => $siteSetting->privacy_policy_mm,

            'us_banner_title_en' => $siteSetting['us_banner_title_en'],
            'us_banner_title_mm' => $siteSetting['us_banner_title_mm'],
            'us_banner_desc_en'  => $siteSetting['us_banner_desc_en'],
            'us_banner_desc_mm'  => $siteSetting['us_banner_desc_mm'],
            //            'banner_action'   => $siteSetting['banner_action'],
            //            'banner_image'    => $siteSetting['banner_image'],
            //
            //            'quote_title_en'      => $siteSetting['quote_title_en'],
            //            'quote_title_mm'      => $siteSetting['quote_title_mm'],
            //            'quote_short_desc_en' => $siteSetting['quote_short_desc_en'],
            //            'quote_short_desc_mm' => $siteSetting['quote_short_desc_mm'],
            //            'quote_desc_en'       => $siteSetting['quote_desc_en'],
            //            'quote_desc_mm'       => $siteSetting['quote_desc_mm'],
            //            'quote_action'        => $siteSetting['quote_action'],
            //            'quote_image'         => $siteSetting['quote_image'],
            //
            //            'goodToKnow_title_en'      => $siteSetting['goodToKnow_title_en'],
            //            'goodToKnow_title_mm'      => $siteSetting['goodToKnow_title_mm'],
            //            'goodToKnow_short_desc_en' => $siteSetting['goodToKnow_short_desc_en'],
            //            'goodToKnow_short_desc_mm' => $siteSetting['goodToKnow_short_desc_mm'],
            //            'goodToKnow_desc_en'       => $siteSetting['goodToKnow_desc_en'],
            //            'goodToKnow_desc_mm'       => $siteSetting['goodToKnow_desc_mm'],
            //            'goodToKnow_action'        => $siteSetting['goodToKnow_action'],
            //            'goodToKnow_image'         => $siteSetting['goodToKnow_image'],

            'us_banner_image' => $siteSetting['us_banner_image'],
            'us_title_en'     => $siteSetting['us_title_en'],
            'us_desc_en'      => $siteSetting['us_desc_en'],
            'us_title_mm'     => $siteSetting['us_title_mm'],
            'us_desc_mm'      => $siteSetting['us_desc_mm'],
            'us_mvv'          => $siteSetting['us_mvv'], //need

            'us_first_contact_title_en' => $siteSetting['us_first_contact_title_en'],
            'us_first_contact_title_mm' => $siteSetting['us_first_contact_title_mm'],
            'us_first_contact_sub_title_en' => $siteSetting['us_first_contact_sub_title_en'],
            'us_first_contact_sub_title_mm' => $siteSetting['us_first_contact_sub_title_mm'],
            'us_first_contact_note_en'  => $siteSetting['us_first_contact_note_en'],
            'us_first_contact_note_mm'  => $siteSetting['us_first_contact_note_mm'],
            'us_first_contact_desc_en'  => $siteSetting['us_first_contact_desc_en'],
            'us_first_contact_desc_mm'  => $siteSetting['us_first_contact_desc_mm'],
            'us_first_contact_image'    => $siteSetting['us_first_contact_image'],

            'us_second_contact_title_en' => $siteSetting['us_second_contact_title_en'],
            'us_second_contact_title_mm' => $siteSetting['us_second_contact_title_mm'],
            'us_second_contact_sub_title_en' => $siteSetting['us_second_contact_sub_title_en'],
            'us_second_contact_sub_title_mm' => $siteSetting['us_second_contact_sub_title_mm'],
            'us_second_contact_note_en'  => $siteSetting['us_second_contact_note_en'],
            'us_second_contact_note_mm'  => $siteSetting['us_second_contact_note_mm'],
            'us_second_contact_desc_en'  => $siteSetting['us_second_contact_desc_en'],
            'us_second_contact_desc_mm'  => $siteSetting['us_second_contact_desc_mm'],
            'us_second_contact_image'    => $siteSetting['us_second_contact_image'],

            'us_footer_title_en' => $siteSetting['us_footer_title_en'],
            'us_footer_title_mm' => $siteSetting['us_footer_title_mm'],
            'us_footer_desc_en'  => $siteSetting['us_footer_desc_en'],
            'us_footer_desc_mm'  => $siteSetting['us_footer_desc_mm'],
            'us_footer_action'   => $siteSetting['us_footer_action'],
            'us_footer_image'    => $siteSetting['us_footer_image'],

            'contact_us_footer_title_en' => $siteSetting['contact_us_footer_title_en'],
            'contact_us_footer_title_mm' => $siteSetting['contact_us_footer_title_mm'],
            'contact_us_sub_title_en' => $siteSetting['contact_us_sub_title_en'],
            'contact_us_sub_title_mm' => $siteSetting['contact_us_sub_title_mm'],
            'contact_us_footer_desc_en'  => $siteSetting['contact_us_footer_desc_en'],
            'contact_us_footer_desc_mm'  => $siteSetting['contact_us_footer_desc_mm'],
            'contact_us_footer_action'   => $siteSetting['contact_us_footer_action'],
            'contact_us_footer_action_title_en'   => $siteSetting['contact_us_footer_action_title_en'],
            'contact_us_footer_action_title_mm'   => $siteSetting['contact_us_footer_action_title_mm'],
            'contact_us_footer_image'    => $siteSetting['contact_us_footer_image'],
            'about' => ['footer' => null, 'banner' => null]
        ];



        $refill =  $this->aboutActionRefill($refill);

        $data = array_merge($refill, $homeattr);



        //            dd($data);

        if ($siteSetting && $homepage) {
            $this->form->fill($data);
        }
    }

    public  function aboutActionRefill($refill)
    {
        $about = SiteSetting::first();

        $refill['about']['banner'] = $this->refillActionLink($about->bannerLink);
        $refill['about']['footer'] = $this->refillActionLink($about->footerLink);

        return $refill;
    }



    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('General Information')
                            ->schema([
                                TextInput::make('phone')
                                    ->tel()
                                    ->placeholder('9xxxxxxxxx')
                                    ->required()
                                    ->prefix('+95')
                                    ->maxLength(12),
                                TextInput::make('facebook')
                                    ->url(),
                                TextInput::make('youtube')
                                    ->url(),
                                TextInput::make('email')
                                    ->email(),
                            ]),

                        Tabs\Tab::make('Home Page')
                            ->schema([

                                Section::make('Step1 : Banners')
                                    ->schema(function () {
                                        $i = 1;
                                        $menu = [];
                                        while ($i < 6) {
                                            $item = Section::make('Banner Upload (' . $i . ')')
                                                ->collapsed()
                                                ->schema([
                                                    TextInput::make("home.banners.{$i}.title_en"),
                                                    TextInput::make("home.banners.{$i}.title_mm"),
                                                    Textarea::make("home.banners.{$i}.desc_en"),
                                                    Textarea::make("home.banners.{$i}.desc_mm"),
                                                    Hidden::make("home.banners.{$i}.old_id"),
                                                    FileUpload::make("home.banners.{$i}.image")
                                                        ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => (string) str_replace(' ','_',str($file->getClientOriginalName())->prepend(date('Y-m-d') . '-' . strtotime(date('H:i:s')) . '_banner-'))),
                                                    Checkbox::make("home.banners.{$i}.action.status")->label('Add Action Button')->live(),

                                                    Fieldset::make()->label('Action Setting')->schema([
                                                        TextInput::make("home.banners.{$i}.action.title_en")->label('Action Text in EN'),
                                                        TextInput::make("home.banners.{$i}.action.title_mm")->label('Action Text in MM'),
                                                        Checkbox::make("home.banners.{$i}.action.is_external")->label('Is External Link'),
                                                        TextInput::make("home.banners.{$i}.action.link")->label('Enter action link!')->columnSpanFull(),
                                                    ])->visible(fn (Get $get) => $get("home.banners.{$i}.action.status")),

                                                ])->columns(2);
                                            $menu[] = $item;
                                            $i++;
                                        }

                                        return $menu;
                                    })->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step2 : Video Section ')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('home.video.link')->label('Paste Youtube link here'),
                                        TextInput::make('home.video.main_title_en')->label('Title in EN'),
                                        TextInput::make('home.video.main_title_mm')->label('Title in MM'),

                                        Textarea::make('home.video.full_desc_en')->label('Enter Full Description in EN'),
                                        Textarea::make('home.video.full_desc_mm')->label('Enter Full Description in MM'),

                                        Checkbox::make('home.video.action.status')->label('Add Action Link')->live(),

                                        //                                            adding action link with field set for link two
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('home.video.action.title_en')->label('Action Text in EN'),
                                            TextInput::make('home.video.action.title_mm')->label('Action Text in MM'),
                                            TextInput::make('home.video.action.link')->label('Enter action link!')->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('home.video.action.status')),

                                    ])->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step3 : Main Section ')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('home.page.main_title_en'),
                                        TextInput::make('home.page.main_title_mm'),
                                        Textarea::make('home.page.desc_en')
                                            ->columnSpanFull(),
                                        Textarea::make('home.page.desc_mm')->columnSpanFull(),
                                        Select::make('home.page.category_list')
                                            ->label('Choose One or More than one for list')
                                            ->multiple()
                                            ->options(fn () => \App\Models\MainCategory::whereHas('page')->get()->pluck('name', 'id') ?? [])->columnSpanFull(),
                                        Checkbox::make('home.page.action.status')->label('Add Action Link')->live(),
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('home.page.action.title_en')->label('Action Text in EN'),
                                            TextInput::make('home.page.action.title_mm')->label('Action Text in MM'),
                                            TextInput::make('home.page.action.link')->label('Enter action link!')->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('home.page.action.status')),

                                    ])->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step4 :Image Section ')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        FileUpload::make('home.img.image')
                                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())->prepend('homepage-banner-')),
                                        Checkbox::make('home.img.action.status')->label('Add Action Link')->live(),
                                        //                                            adding action link with field set for link two
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('home.img.action.title_en')->label('Action Text in EN'),
                                            TextInput::make('home.img.action.title_mm')->label('Action Text in MM'),
                                            TextInput::make('home.img.action.link')->label('Enter action link!')->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('home.img.action.status')),

                                    ])->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step5 :Good To Know')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        Select::make('home.blog.selected_value')
                                            ->multiple()
                                            ->options(fn () => GoodToKnow::orderBy('id', 'desc')->get()->pluck('cover_title_en', 'id') ?? [])->maxItems(3)->columnSpanFull(),
                                    ])->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step6: Project Reference ')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        Select::make('home.prj_ref.selected_value')
                                            ->multiple()
                                            ->options(function () {
                                                return MainCategory::whereHas('parent', function ($q): void {
                                                    $q->whereHas('type', function ($query): void {
                                                        $query->where('name', 'Project Reference');
                                                    });
                                                })
                                                    ->orderBy('id', 'desc')->get()->pluck('name', 'id') ?? [];
                                            })->maxItems(3),
                                        TextInput::make('home.prj_ref.title_en'),
                                        TextInput::make('home.prj_ref.title_mm'),
                                        Textarea::make('home.prj_ref.desc_en'),
                                        Textarea::make('home.prj_ref.desc_mm'),
                                    ])->columns([
                                        'sm'  => 2,
                                        'xl'  => 2,
                                        '2xl' => 2,
                                    ]),

                                Section::make('Step7: Footer')
                                    ->collapsed()
                                    ->collapsible()
                                    ->schema([
                                        Select::make('home.footer.selected_id')
                                            ->label('Select Footer')
                                            ->hiddenLabel()
                                            ->options(fn () => Footer::whereNotNull('title_en')->get()->pluck('title_en', 'id') ?? [])
                                            ->live()
                                            ->columnSpanFull(),

                                        FooterVerticalCard::make('')
                                            ->items(function (Get $get) {
                                                $footer_id = $get('footer_id');

                                                if (is_null($footer_id)) {
                                                    return;
                                                }

                                                return Footerdetail::where('footer_id', $footer_id)->get()->map(function ($record) {
                                                    return [
                                                        'title'             => $record->title,
                                                        'image'             => $record->image,
                                                        'desc'              => $record->desc,
                                                        'action_link_exist' => $record->action_link_exist,
                                                        'acton_link_type'   => $record->action_link_type,
                                                        'slug'              => $record->action_link,
                                                    ];
                                                });
                                            })->columnSpanFull(),
                                    ])->columns(3),

                            ]),

                        Tabs\Tab::make('About Us')
                            ->schema([

                                Section::make('Step 1: Banner')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('us_banner_title_en')->label('Banner Title In EN'),
                                        TextInput::make('us_banner_title_mm')->label('Banner Title In MM'),
                                        Textarea::make('us_banner_desc_en')->label('Banner Description In EN'),
                                        Textarea::make('us_banner_desc_mm')->label('Banner Description In MM'),
                                        FileUpload::make('us_banner_image')->label('About Us Banner image'),
                                        Checkbox::make('about.banner.action.status')->label('Add Action Link')->live(),
                                        //                                            adding action link with field set for link two
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('about.banner.action.title_en')->label('Action Text in EN'),
                                            Checkbox::make('about.banner.action.is_external')->label('External link?'),
                                            TextInput::make('about.banner.action.title_mm')->label('Action Text in MM'),
                                            TextInput::make('about.banner.action.link')
                                                ->label('Enter action link!')
                                                ->url()
                                                ->requiredIf('about.banner.action.status', true)
                                                ->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('about.banner.action.status')),
                                    ])->columns(2)->columnSpanFull()->label('Banner'),




                                Section::make('Step 2: Main Section')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('us_title_en')->label('About us Title in EN'),
                                        TextInput::make('us_title_mm')->label('About us Title in MM'),
                                        RichEditor::make('us_desc_en')->label('Description in EN')
                                            ->columnSpanFull()->toolbarButtons([]),
                                        RichEditor::make('us_desc_mm')->label('Description in MM')->columnSpanFull()->toolbarButtons([]),
                                        Repeater::make('us_mvv')
                                            ->label('Mission && Vision')
                                            ->schema([
                                                TextInput::make('title_en')->label('Title in En'),
                                                TextInput::make('title_mm')->label('Title in Mm'),
                                                TextInput::make('note_en')->label('Short Description in En'),
                                                TextInput::make('note_mm')->label('Short Description in Mm'),
                                                TextInput::make('desc_en')->label('Description in En')->columnSpanFull(),
                                                TextInput::make('desc_mm')->label('Description in Mm')->columnSpanFull(),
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
                                Section::make('Step 3: Blog Section')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        Section::make([
                                            TextInput::make('us_first_contact_title_en')->label('Title in EN'),
                                            TextInput::make('us_first_contact_title_mm')->label('Title in MM'),
                                            TextInput::make('us_first_contact_sub_title_en')->label('Sub Title in EN'),
                                            TextInput::make('us_first_contact_sub_title_mm')->label('Sub Title in MM'),
                                            Textarea::make('us_first_contact_desc_en')->label('Descriptiong in EN')->columnSpanFull(),
                                            Textarea::make('us_first_contact_desc_mm')->label('Description in MM')->columnSpanFull(),
                                            Textarea::make('us_first_contact_note_en')->label('Leave Message in EN'),
                                            Textarea::make('us_first_contact_note_mm')->label('Leave Message in MM'),
                                            FileUpload::make('us_first_contact_image')->label('Upload Photo'),

                                        ])->columns(2)->description('Data of HEALTH & SAFETY'),
                                        Section::make([
                                            TextInput::make('us_second_contact_title_en')->label('Title in En'),
                                            TextInput::make('us_second_contact_title_mm')->label('Title in MM'),
                                            TextInput::make('us_second_contact_sub_title_en')->label('Sub Title in EN'),
                                            TextInput::make('us_second_contact_sub_title_mm')->label('Sub Title in MM'),

                                            Textarea::make('us_second_contact_desc_en')->columnSpanFull()->label('Description in EN'),
                                            Textarea::make('us_second_contact_desc_mm')->columnSpanFull()->label('Description in MM'),
                                            Textarea::make('us_second_contact_note_en')->label('Leave Message in EN'),
                                            Textarea::make('us_second_contact_note_mm')->label('Leave Message in MM'),
                                            FileUpload::make('us_second_contact_image')->label('Upload Photo'),
                                        ])->columns(2)->description('Data of ENVIRONMENT Photo'),
                                    ])
                                    ->columnSpanFull(),
                                Section::make('Step 4: Footer Section')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('us_footer_title_en')->label('Footer Title In EN'),
                                        TextInput::make('us_footer_title_mm')->label('Footer Title In MM'),
                                        Textarea::make('us_footer_desc_en')->label('Footer Description In En'),
                                        Textarea::make('us_footer_desc_mm')->label('Footer Description In Mm'),
                                        FileUpload::make('us_footer_image')->label('About us Footer Image'),
                                        Checkbox::make('about.footer.action.status')->label('Add Action Link')->live(),
                                        //                                            adding action link with field set for link two
                                        Fieldset::make()->label('Setting')->schema([
                                            TextInput::make('about.footer.action.title_en')->label('Action Text in EN'),
                                            TextInput::make('about.footer.action.title_mm')->label('Action Text in MM'),
                                            Checkbox::make('about.banner.action.is_external')->label('External link?'),
                                            TextInput::make('about.footer.action.link')->label('Enter action link!')->columnSpanFull(),
                                        ])->visible(fn (Get $get) => $get('about.footer.action.status')),
                                    ])->columns(2)->columnSpanFull(),

                            ])
                            ->columns(3),

                        Tabs\Tab::make('Support us')
                            ->schema([
                                Section::make()
                                    ->description('Settings for support us page.')
                                    ->schema([

                                        Section::make()
                                            ->schema([
                                                TextInput::make('support.banner_title_en')->label('banner Title in EN'),
                                                TextInput::make('support.banner_title_mm')->label('banner Title in MM'),
                                                Textarea::make('support.banner_desc_en')->label('Banner Description in EN')->columnSpanFull(),
                                                Textarea::make('support.banner_desc_mm')->label('Banner Description in MM')->columnSpanFull(),
                                                FileUpload::make('support.banner_image'),

                                                Checkbox::make("support.banner.action.status")->label('Add Banner Action Button')->live(),

                                                Fieldset::make()->label('Action Setting')->schema([
                                                    TextInput::make("support.banner.action.title_en")->label('Action Text in EN')->requiredIf('support.banner.action.status', true),
                                                    TextInput::make("support.banner.action.title_mm")->label('Action Text in MM')->requiredIf('support.banner.action.status', true),
                                                    Checkbox::make("support.banner.action.is_external")->label('Is External Link')->requiredIf('support.banner.action.status', true),
                                                    TextInput::make("support.banner.action.link")->label('Enter action link!')
                                                        ->url()
                                                        ->requiredIf('support.banner.action.status', true)
                                                        ->columnSpanFull(),
                                                ])->visible(fn (Get $get) => $get("support.banner.action.status")),
                                            ])->columns(2)->columnSpanFull()->description('Banner Section'),



                                        Group::make()
                                            ->schema([
                                                Section::make()
                                                    ->collapsible()
                                                    ->collapsed()
                                                    ->schema([
                                                        TextInput::make('support.quote_title_en')->label('Quote Title in En'),
                                                        TextInput::make('support.quote_title_mm')->label('Quote Title in Mm'),
                                                        Textarea::make('support.quote_short_desc_en')->label('Quote Short Description in En'),
                                                        Textarea::make('support.quote_short_desc_mm')->label('Quote Short Description in Mm'),
                                                        TextInput::make('support.quote_desc_en')->label('Quote Description in En'),
                                                        TextInput::make('support.quote_desc_mm')->label('Quote Description in Mm'),

                                                        FileUPload::make('support.quote_image'),

                                                        Checkbox::make("support.quote.action.status")->label('Add Action Button')->live(),

                                                        Fieldset::make()->label('Action Setting')->schema([
                                                            TextInput::make("support.quote.action.title_en")->label('Action Text in EN'),
                                                            TextInput::make("support.quote.action.title_mm")->label('Action Text in MM'),
                                                            Checkbox::make("support.quote.action.is_external")->label('Is External Link'),
                                                            TextInput::make("support.quote.action.link")
                                                                ->url()
                                                                ->requiredIf('support.quote.action.status', true)
                                                                ->label('Enter action link!')
                                                                ->columnSpanFull(),
                                                        ])->visible(fn (Get $get) => $get("support.quote.action.status")),
                                                    ])->columns(2)->description('Quote Section'),

                                                Section::make()
                                                    ->collapsed()
                                                    ->collapsible()
                                                    ->schema([
                                                        TextInput::make('support.goodToKnow_title_en')->label('Good to Know Title in EN'),
                                                        TextInput::make('support.goodToKnow_title_mm')->label('Good to Know Title in MM'),
                                                        Textarea::make('support.goodToKnow_short_desc_en')->label('Good to Know Short Description in EN'),
                                                        Textarea::make('support.goodToKnow_short_desc_mm')->label('Good to Know Short Description in MM'),
                                                        Textarea::make('support.goodToKnow_desc_en')->label('Good to Know Description in EN'),
                                                        Textarea::make('support.goodToKnow_desc_mm')->label('Good to Know Description in MM'),
                                                        FileUpload::make('support.goodToKnow_image'),
                                                        Checkbox::make("support.gtoknow.action.status")->label('Add Action Button')->live(),

                                                        Fieldset::make()->label('Action Setting')->schema([
                                                            TextInput::make("support.gtoknow.action.title_en")->label('Action Text in EN'),
                                                            TextInput::make("support.gtoknow.action.title_mm")->label('Action Text in MM'),
                                                            Checkbox::make("support.gtoknow.action.is_external")->label('Is External Link'),
                                                            TextInput::make("support.gtoknow.action.link")
                                                                ->label('Enter action link!')
                                                                ->url()
                                                                ->requiredIf('support.gtoknow.action.status', true)
                                                                ->columnSpanFull(),
                                                        ])->visible(fn (Get $get) => $get("support.gtoknow.action.status")),
                                                    ])->columns(2)->description('data of good to know'),
                                            ])->columnSpanFull(),

                                    ]),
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
                            ])
                            ->columns(2),
                        Tabs\Tab::make('Contact us (Footer Section)')
                            ->schema([
                                TextInput::make('contact_us_footer_title_en')->label('  Title in EN'),
                                TextInput::make('contact_us_footer_title_mm')->label('  Title in MM'),
                                TextInput::make('contact_us_sub_title_en')->label('  Sub Title in EN'),
                                TextInput::make('contact_us_sub_title_mm')->label('  Sub Title in MM'),
                                TextInput::make('contact_us_footer_desc_en')->label('  Description in EN'),
                                TextInput::make('contact_us_footer_desc_mm')->label('  Description in MM'),

                                FileUpload::make('contact_us_footer_image')->required(),
                                Fieldset::make()->label('Action Setting')->schema([
                                    TextInput::make('contact_us_footer_action_title_en')->label('Action Title in EN')
                                        ->required(),
                                    TextInput::make('contact_us_footer_action_title_mm')->label('Action Title in MM')
                                        ->required(),
                                    TextInput::make('contact_us_footer_action')->label('Enter URL or Phone No')
                                        ->required(),
                                ]),
                            ]),

                        /* Tabs\Tab::make('Contact us')
                            ->schema([
                                TextInput::make('contact_us_footer_title_en')->label('Contact us Footer Title in EN'),
                                TextInput::make('contact_us_footer_title_mm')->label('Contact us Footer Title in MM'),
                                TextInput::make('contact_us_sub_title_en')->label('Contact us Footer Sub Title in EN'),
                                TextInput::make('contact_us_sub_title_mm')->label('Contact us Footer Sub Title in MM'),
                                TextInput::make('contact_us_footer_desc_en')->label('Contact us Footer Description in EN'),
                                TextInput::make('contact_us_footer_desc_mm')->label('Contact us Footer Description in MM'),
                                TextInput::make('contact_us_footer_action')->label('Enter Link')->url(),
                                TextInput::make('contact_us_footer_action_title_en')->label('Action Title in EN')->requiredWith('contact_us_footer_action'),
                                TextInput::make('contact_us_footer_action_title_mm')->label('Action Title in MM')->requiredWith('contact_us_footer_action'),
                                FileUpload::make('contact_us_footer_image')->required(),
                            ]),*/

                    ]),

            ])
            ->statePath('data');
    }

    public function save()
    {
        try {
            $data = $this->form->getState();


            //            for support page save

            $existingSettings = SiteSetting::firstOrNew(['id' => 1]);
            $attributes = [
                'phone'             => $data['phone'] ?? null,
                'facebook'          => $data['facebook'] ?? null,
                'youtube'           => $data['youtube'] ?? null,
                'email'             => $data['email'] ?? null,
                'privacy_policy_en' => $data['privacy_policy_en'] ?? null,
                'privacy_policy_mm' => $data['privacy_policy_mm'] ?? null,

                'us_title_en'                => $data['us_title_en'],
                'us_title_mm'                => $data['us_title_mm'],
                'us_desc_en'                 => $data['us_desc_en'],
                'us_desc_mm'                 => $data['us_desc_mm'],
                'us_mvv'                     => $data['us_mvv'],
                'us_first_contact_title_en'  => $data['us_first_contact_title_en'],
                'us_first_contact_title_mm'  => $data['us_first_contact_title_mm'],
                'us_first_contact_sub_title_en'  => $data['us_first_contact_sub_title_en'],
                'us_first_contact_sub_title_mm'  => $data['us_first_contact_sub_title_mm'],
                'us_first_contact_note_en'   => $data['us_first_contact_note_en'],
                'us_first_contact_note_mm'   => $data['us_first_contact_note_mm'],
                'us_first_contact_desc_en'   => $data['us_first_contact_desc_en'],
                'us_first_contact_desc_mm'   => $data['us_first_contact_desc_mm'],
                'us_first_contact_image'     => $data['us_first_contact_image'],
                'us_second_contact_title_en' => $data['us_second_contact_title_en'],
                'us_second_contact_title_mm' => $data['us_second_contact_title_mm'],
                'us_second_contact_sub_title_en' => $data['us_second_contact_sub_title_en'],
                'us_second_contact_sub_title_mm' => $data['us_second_contact_sub_title_mm'],
                'us_second_contact_note_en'  => $data['us_second_contact_note_en'],
                'us_second_contact_note_mm'  => $data['us_second_contact_note_mm'],
                'us_second_contact_desc_en'  => $data['us_second_contact_desc_en'],
                'us_second_contact_desc_mm'  => $data['us_second_contact_desc_mm'],
                'us_second_contact_image'    => $data['us_second_contact_image'],
                'us_banner_image'           => $data['us_banner_image'],
                'us_banner_title_en'        => $data['us_banner_title_en'],
                'us_banner_title_mm'        => $data['us_banner_title_mm'],
                'us_banner_desc_en'         => $data['us_banner_desc_en'],
                'us_banner_desc_mm'         => $data['us_banner_desc_mm'],

                'us_footer_title_en'        => $data['us_footer_title_en'],
                'us_footer_title_mm'        => $data['us_footer_title_mm'],
                'us_footer_desc_en'         => $data['us_footer_desc_en'],
                'us_footer_desc_mm'         => $data['us_footer_desc_mm'],
                'us_footer_image'         => $data['us_footer_image'],

                'contact_us_footer_title_en'        => $data['contact_us_footer_title_en'],
                'contact_us_footer_title_mm'        => $data['contact_us_footer_title_mm'],
                'contact_us_sub_title_en'        => $data['contact_us_sub_title_en'],
                'contact_us_sub_title_mm'        => $data['contact_us_sub_title_mm'],
                'contact_us_footer_desc_en'         => $data['contact_us_footer_desc_en'],
                'contact_us_footer_desc_mm'         => $data['contact_us_footer_desc_mm'],
                'contact_us_footer_action'          => $data['contact_us_footer_action'],
                'contact_us_footer_action_title_en' => $data['contact_us_footer_action_title_en'],
                'contact_us_footer_action_title_mm' => $data['contact_us_footer_action_title_mm'],
                'contact_us_footer_image'           => $data['contact_us_footer_image'],

            ];







            $new_attr = array_merge($existingSettings->toArray(), $attributes);

            $homeAttr = $data['home'];
            $this->updateHome($homeAttr);

            $this->supportSave($data['support']);



            SiteSetting::updateOrCreate(['id' => 1], $attributes);

            //            dd(SiteSetting::first());


            $this->aboutUsSave($data['about']);
        } catch (Halt $exception) {
            return $exception;
        }

        Notification::make()
            ->success()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->send();
    }

    public  function supportSave($inputs)
    {

        $support_inputs = Arr::except($inputs, ['banner', 'quote', 'gtoknow']);
        $action_list = Arr::only($inputs, ['banner', 'quote', 'gtoknow']);
        $support = Supportpage::first();


        $support->update($support_inputs);


        if (array_key_exists('banner', $action_list) && ($action_list['banner']['action']['status'] == true)) {
            $link = $action_list['banner']['action'];


            $support->bannerLink()->updateOrCreate([
                'model_id' => $support->id, 'model_type' => 'App\Models\Supportpage',
                'grade' => config('helper.link_grade.setting_support_banner')
            ], [
                'title_en'    => $link['title_en'] ?? null,
                'title_mm'    => $link['title_mm'] ?? null,
                'is_internal' => $link['is_external'] ?? false,
                'value'       => $link['link'] ?? null,
                'action_type' => 1,
            ]);
        } else {
            if ($support->bannerLink) {
                $support->bannerLink()->delete();
            }
        }

        if (array_key_exists('quote', $action_list) && ($action_list['quote']['action']['status'] == true)) {
            $link = $action_list['quote']['action'];

            $support->quotLink()->updateOrCreate([
                'model_id' => $support->id, 'model_type' => 'App\Models\Supportpage',
                'grade' => config('helper.link_grade.setting_support_quote')
            ], [
                'title_en'    => $link['title_en'] ?? null,
                'title_mm'    => $link['title_mm'] ?? null,
                'is_internal' => $link['is_external'] ?? false,
                'value'       => $link['link'] ?? null,
                'action_type' => 1,
            ]);
        } else {
            if ($support->quotLink) {
                $support->quotLink()->delete();
            }
        }

        if (array_key_exists('gtoknow', $action_list) && ($action_list['gtoknow']['action']['status'] == true)) {
            $link = $action_list['gtoknow']['action'];



            $support->gtoKLink()->updateOrCreate([
                'model_id' => $support->id, 'model_type' => 'App\Models\Supportpage',
                'grade' => config('helper.link_grade.setting_support_gtoknow')
            ], [
                'title_en'    => $link['title_en'] ?? null,
                'title_mm'    => $link['title_mm'] ?? null,
                'is_internal' => $link['is_external'] ?? false,
                'value'       => $link['link'] ?? null,
                'action_type' => 1,
            ]);
        } else {
            if ($support->gtoKLink) {
                $support->gtoKLink()->delete();
            }
        }
    }

    public  function aboutUsSave($inputs)
    {



        $siteSetting = SiteSetting::first();

        $action_list = Arr::only($inputs, ['banner', 'footer']);


        if (array_key_exists('banner', $action_list) && ($action_list['banner']['action']['status'] == true)) {
            $link = $action_list['banner']['action'];

            $siteSetting->bannerLink()->updateOrCreate([
                'model_id' => $siteSetting->id, 'model_type' => 'App\Models\SiteSetting',
                'grade' => config('helper.link_grade.setting_about_banner')
            ], [
                'title_en'    => $link['title_en'] ?? null,
                'title_mm'    => $link['title_mm'] ?? null,
                'is_internal' => $link['is_external'] ?? false,
                'value'       => $link['link'] ?? null,
                'action_type' => 1,
            ]);
        } else {
            if ($siteSetting->bannerLink) {
                $siteSetting->bannerLink()->delete();
            }
        }


        if (array_key_exists('footer', $action_list) && ($action_list['footer']['action']['status'] == true)) {
            $link = $action_list['footer']['action'];

            $siteSetting->footerLink()->updateOrCreate([
                'model_id' => $siteSetting->id, 'model_type' => 'App\Models\SiteSetting',
                'grade' => config('helper.link_grade.setting_about_footer')
            ], [
                'title_en'    => $link['title_en'] ?? null,
                'title_mm'    => $link['title_mm'] ?? null,
                'is_internal' => $link['is_external'] ?? false,
                'value'       => $link['link'] ?? null,
                'action_type' => 1,
            ]);
        } else {
            if ($siteSetting->footerLink) {
                $siteSetting->footerLink()->delete();
            }
        }
    }

    public function updateHome($inputs)
    {

        //        banner detail create and update
        $homepage = HomePage::first();
        //for banner saving
        if ($homepage->banner) {
            $banner = $homepage->banner;
        } else {
            $banner = Banner::create([
                'name'         => 'DKSH Home Page',
                'home_page_id' => $homepage->id,
                'default_page' => true,
            ]);
        }

        if (array_key_exists('banners', $inputs)) {
            foreach ($inputs['banners'] as $item) {
                if (!is_null($item['old_id'])) {
                    $bd = Bannerdetail::find($item['old_id']);

                    if ($bd->image && $bd->image !== $item['image']) {
                        if (Storage::exists('public/' . $bd->image)) {
                            Storage::delete('public/' . $bd->image);
                        }
                    }

                    $temp_arr = [
                        'banner_id' => $banner->id,
                        'title_mm'  => $item['title_mm'],
                        'title_en'  => $item['title_en'],
                        'desc_en'   => $item['desc_en'],
                        'desc_mm'   => $item['desc_mm'],
                        'image'     => $item['image'],
                    ];

                    if ($item['action']['status'] === true) {
                        $temp_arr['action_exist'] = true;
                        $temp_arr['action_en'] = $item['action']['title_en'];
                        $temp_arr['action_mm'] = $item['action']['title_mm'];
                        $temp_arr['is_external'] = $item['action']['is_external'] === true ? 1 : 0;
                        $temp_arr['slug'] = $item['action']['link'];
                    } else {
                        $temp_arr['action_exist'] = false;
                        $temp_arr['action_en'] = null;
                        $temp_arr['action_mm'] = null;
                        $temp_arr['is_external'] = false;
                        $temp_arr['slug'] = null;
                    }
                    $bd->update($temp_arr);
                }
            }
        }

        //        for video section
        if (array_key_exists('video', $inputs)) {
            $video = $inputs['video'];

            $homepage->video_link = $video['link'];
            $homepage->video_main_title_en = $video['main_title_en'];
            $homepage->video_main_title_mm = $video['main_title_mm'];
            $homepage->video_full_desc_en = $video['full_desc_en'];
            $homepage->video_full_desc_mm = $video['full_desc_mm'];
            $homepage->video_full_desc_mm = $video['full_desc_mm'];

            if (
                array_key_exists('action', $video) &&
                array_key_exists('status', $video['action'])
            ) {
                $homepage->video_action_status = $video['action']['status'];

                //            for link creating
                if ($video['action']['status'] === true) {
                    $this->linkCreate($video, $homepage, 'App\Models\HomePage', 2);
                } else {
                    if ($homepage->videoLink) {
                        $homepage->videoLink()->delete();
                    }
                }
            }
        }

        //            update main page setting

        if (array_key_exists('page', $inputs)) {
            $p_setting = $inputs['page'];
            $homepage->main_title_en = $p_setting['main_title_en'];
            $homepage->main_title_mm = $p_setting['main_title_mm'];
            $homepage->page_desc_en = $p_setting['desc_en'];
            $homepage->page_desc_mm = $p_setting['desc_mm'];
            $homepage->category_list = $p_setting['category_list'];

            if (
                array_key_exists('action', $p_setting) &&
                array_key_exists('status', $p_setting['action'])
            ) {
                $homepage->page_action_status = $p_setting['action']['status'];

                //            for link creating
                if ($p_setting['action']['status'] === true) {
                    $this->linkCreate($p_setting, $homepage, 'App\Models\HomePage', config('helper.link_grade.main_sec'));
                } else {
                    if ($homepage->videoLink) {
                        $homepage->mainSecLink()->delete();
                    }
                }
            }
        }

        //        for image uploading

        if (array_key_exists('img', $inputs)) {
            $img_setting = $inputs['img'];

            $homepage->m_img = $img_setting['image'];

            //            dd($img_setting);

            if (
                array_key_exists('action', $img_setting) &&
                array_key_exists('status', $img_setting['action'])
            ) {
                $homepage->m_img_action_status = $img_setting['action']['status'];

                //            for link creating
                if ($img_setting['action']['status'] === true) {
                    $this->linkCreate($img_setting, $homepage, 'App\Models\HomePage', config('helper.link_grade.img_sec'));
                } else {
                    if ($homepage->imgLink) {
                        $homepage->imgLink()->delete();
                    }
                }
            }
        }

        //        for good to know (blog)

        if (array_key_exists('blog', $inputs)) {
            $blog_setting = $inputs['blog'];

            $homepage->good_to_knows = json_encode($blog_setting['selected_value']);

            // dd($img_setting);
        }

        //        for project ref

        if (array_key_exists('blog', $inputs)) {
            $prj_setting = $inputs['prj_ref'];

            $homepage->prj_ref = json_encode($prj_setting['selected_value']);
            $homepage->prj_ref_title_en = json_encode($prj_setting['title_en']);
            $homepage->prj_ref_title_mm = json_encode($prj_setting['title_mm']);
            $homepage->prj_ref_desc_en = json_encode($prj_setting['desc_en']);
            $homepage->prj_ref_desc_mm = json_encode($prj_setting['desc_mm']);
            //            dd($img_setting);
        }

        //        home footer

        if (array_key_exists('footer', $inputs)) {
            $homepage->footer_id = $inputs['footer']['selected_id'];
        }

        $homepage->save();

        $homepage->refresh();

        return true;
    }

    public  function getSupportPageRefill($page, $homeattr)
    {
        $page = Supportpage::first();
        $default_item = [
            'banner_title_en' => $page->banner_title_en,
            'banner_title_mm' => $page->banner_title_mm,
            'banner_desc_en' => $page->banner_desc_en,
            'banner_image' => $page->banner_image,
            'support_title_en' => $page->support_title_en,
            'support_title_en' => $page->support_title_mm,
            'goodToKnow_title_en' => $page->goodToKnow_title_en,
            'goodToKnow_title_en' => $page->goodToKnow_title_mm,
            'goodToKnow_short_desc_en' => $page->goodToKnow_short_desc_en,
            'goodToKnow_short_desc_mm' => $page->goodToKnow_short_desc_mm,
            'goodToKnow_desc_en' => $page->goodToKnow_desc_en,
            'goodToKnow_desc_mm' => $page->goodToKnow_desc_mm,
            'quote_short_desc_mm' => $page->quote_short_desc_mm,
            'quote_short_desc_en' => $page->quote_short_desc_en,
            'quote_desc_en' => $page->quote_desc_en,
            'quote_desc_mm' => $page->quote_desc_mm,
            'quote_title_mm' => $page->quote_title_mm,
            'quote_title_en' => $page->quote_title_en,
            'quote_image' => $page->quote_image,
            'goodToKnow_image' => $page->goodToKnow_image,
            'banner' => [],
            'quote' => [],
            'gtoKnow' => []

        ];




        if ($page->bannerLink) {
            $default_item['banner'] = $this->refillActionLink($page->bannerLink);
            $default_item['banner'][] = $this->refillActionLink($page->bannerLink);
        }

        if ($page->quotLink) {
            $default_item['quote'] = $this->refillActionLink($page->quotLink);
        }

        if ($page->gtoKLink) {
            $default_item['gtoknow'] = $this->refillActionLink($page->gtoKLink);
        }

        $homeattr['support'] = [...$default_item, ...$homeattr];



        return $homeattr;
    }

    public  function refillActionLink($link)
    {
        $link_arr = [];

        if ($link) {
            $blink = $link;
            $link_arr['action'] = [
                'status'   => true,
                'title_en' => $blink->title_en,
                'title_mm' => $blink->title_mm,
                'is_external' => $blink->is_internal,
                'link'     => $blink->value,
            ];
        } else {
            $link_arr['action'] = [
                'status' => false,
            ];
        }


        return $link_arr;
    }

    public function linkCreate($video, $homepage, $model_type, $grade)
    {
        $link = $video['action'];

        $homepage->videoLink()->updateOrCreate(['model_id' => $homepage->id, 'model_type' => $model_type, 'grade' => $grade], [
            'title_en'    => $link['title_en'],
            'title_mm'    => $link['title_mm'],
            'is_internal' => false,
            'value'       => $link['link'],
            'action_type' => 1,
        ]);

        return true;
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public  function getHomePageRefill($homepage, $homeattr)
    {
        if (!is_null($homepage)) {
            if ($homepage->banner) {
                $homeBanners = $homepage->banner->details;
            } else {
                $homeBanners = [];
            }

            foreach ($homeBanners as $k => $hb) {
                $k += 1;

                $item = [
                    'title_en' => $hb->title_en,
                    'title_mm' => $hb->title_mm,
                    'desc_en'  => $hb->desc_en,
                    'desc_mm'  => $hb->desc_mm,
                    'image'    => $hb->image,
                    'old_id'   => $hb->id,
                    'action'   => [
                        'status'      => $hb->action_exist,
                        'title_en'    => $hb->action_en,
                        'title_mm'    => $hb->action_mm,
                        'is_external' => $hb->is_external === 1 ? true : false,
                        'link'        => $hb->slug,
                    ],
                ];
                $homeattr['home']['banners'][$k] = $item;
            }

            //        refilling  video
            $link_edit = [];
            $link_edit['link'] = $homepage->video_link;
            $link_edit['main_title_en'] = $homepage->video_main_title_en;
            $link_edit['main_title_mm'] = $homepage->video_main_title_mm;
            $link_edit['full_desc_en'] = $homepage->video_full_desc_en;
            $link_edit['full_desc_mm'] = $homepage->video_full_desc_mm;

            if ($homepage->videoLink) {
                $vLink = $homepage->videoLink;
                $link_edit['action'] = [
                    'status'   => true,
                    'title_en' => $vLink->title_en,
                    'title_mm' => $vLink->title_mm,
                    'link'     => $vLink->value,
                ];
            } else {
                $link_edit['action'] = [
                    'status' => false,
                ];
            }

            $homeattr['home']['video'] = $link_edit;

            //main page section
            $home_page_setting = [
                'main_title_en' => $homepage->main_title_en,
                'main_title_mm' => $homepage->main_title_mm,
                'desc_en'       => $homepage->page_desc_en,
                'desc_mm'       => $homepage->page_desc_mm,
                'category_list' => !is_null($homepage->category_list) ? \App\Models\MainCategory::whereIn('id', json_decode($homepage->category_list))->pluck('id') : [],
            ];

            if ($homepage->mainSecLink) {
                $vLink = $homepage->mainSecLink;
                $home_page_setting['action'] = [
                    'status'   => true,
                    'title_en' => $vLink->title_en,
                    'title_mm' => $vLink->title_mm,
                    'link'     => $vLink->value,
                ];
            } else {
                $home_page_setting['action'] = [
                    'status' => false,
                ];
            }

            $homeattr['home']['page'] = $home_page_setting;

            //        for middle homepage setting

            $home_img_setting = [
                'image' => $homepage->m_img,

            ];

            if ($homepage->imgLink) {
                $vLink = $homepage->imgLink;
                $home_img_setting['action'] = [
                    'status'   => true,
                    'title_en' => $vLink->title_en,
                    'title_mm' => $vLink->title_mm,
                    'link'     => $vLink->value,
                ];
            } else {
                $home_img_setting['action'] = [
                    'status' => false,
                ];
            }

            $homeattr['home']['img'] = $home_img_setting;

            //        for blog refilling

            if ($homepage->good_to_knows) {
                $blog_list = GoodToKnow::whereIn('id', json_decode($homepage->good_to_knows))->pluck('id')->toArray();
            } else {
                $blog_list = [];
            }

            $homeattr['home']['blog']['selected_value'] = $blog_list;

            //        for project ref

            if ($homepage->prj_ref) {
                $prj_ref_list = MainCategory::whereIn('id', json_decode($homepage->prj_ref))->pluck('id')->toArray();
            } else {
                $prj_ref_list = [];
            }

            $homeattr['home']['prj_ref']['selected_value'] = $prj_ref_list;
            $homeattr['home']['prj_ref']['prj_ref_title_en'] = $homepage->prj_ref_title_en;
            $homeattr['home']['prj_ref']['prj_ref_title_en'] = $homepage->prj_ref_title_mm;
            $homeattr['home']['prj_ref']['prj_ref_title_en'] = $homepage->prj_ref_desc_en;
            $homeattr['home']['prj_ref']['prj_ref_title_en'] = $homepage->prj_ref_desc_en;
            $homeattr['home']['footer']['selected_id'] = $homepage->footer_id;
        }

        return $homeattr;
    }
}
