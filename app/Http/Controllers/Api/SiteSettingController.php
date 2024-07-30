<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerDetailResource;
use App\Http\Resources\FooterResource;
use App\Http\Resources\GoodToKnowListResource;
use App\Http\Resources\LinkResource;
use App\Http\Resources\MainCategoryresource;
use App\Models\GoodToKnow;
use App\Models\HomePage;
use App\Models\MainCategory;
use App\Models\SiteSetting;
use App\Models\Supportpage;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function siteMeta()
    {
        $siteSetting = SiteSetting::select('phone', 'facebook', 'youtube', 'email', 'privacy_policy_en', 'privacy_policy_mm')->first();

        if ($siteSetting) {
            $siteSettingData = $siteSetting->toArray();
            $privacyPolicy = [
                'privacy_policy_en' => $siteSettingData['privacy_policy_en'],
                'privacy_policy_mm' => $siteSettingData['privacy_policy_mm'],
            ];
            unset($siteSettingData['created_at'], $siteSettingData['updated_at'], $siteSettingData['id'], $siteSettingData['privacy_policy_en'], $siteSettingData['privacy_policy_mm']);
            $siteSettingData['privacy_policy'] = $privacyPolicy;

            return response()->json($siteSettingData);
        } else {
            return response()->json([], 404);
        }
    }

    public function getSupport()
    {
        $siteSetting = Supportpage::first();
        // dd($siteSetting->footer_title_en);
        if ($siteSetting) {
            $siteSettingData = $siteSetting->toArray();
            $groupedData = [
                'banner' => [
                    'title' => [
                        'en' => $siteSettingData['banner_title_en'],
                        'mm' => $siteSettingData['banner_title_mm'] ?? $siteSettingData['banner_title_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['banner_desc_en'],
                        'mm' => $siteSettingData['banner_desc_mm'] ?? $siteSettingData['banner_desc_en'],
                    ],
                    'action' => new LinkResource($siteSetting->bannerLink),
                    'image'  => $siteSetting->banner_image ? url('storage/'.$siteSetting->banner_image) : null,
                ],
                'quote' => [
                    'title' => [
                        'en' => $siteSettingData['quote_title_en'],
                        'mm' => $siteSettingData['quote_title_mm'] ?? $siteSettingData['quote_title_en'],
                    ],
                    'short_desc' => [
                        'en' => $siteSettingData['quote_short_desc_en'],
                        'mm' => $siteSettingData['quote_short_desc_mm'] ?? $siteSettingData['quote_short_desc_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['quote_desc_en'],
                        'mm' => $siteSettingData['quote_desc_mm'] ?? $siteSettingData['quote_desc_en'],
                    ],
                    'action' => new LinkResource($siteSetting->quotLink),
                    'image'  => $siteSetting->quote_image ? url('storage/'.$siteSetting->quote_image) : null,
                ],
                'goodToKnow' => [
                    'title' => [
                        'en' => $siteSettingData['goodToKnow_title_en'],
                        'mm' => $siteSettingData['goodToKnow_title_mm'] ?? $siteSettingData['goodToKnow_title_en'],
                    ],
                    'short_desc' => [
                        'en' => $siteSettingData['goodToKnow_short_desc_en'],
                        'mm' => $siteSettingData['goodToKnow_short_desc_mm'] ?? $siteSettingData['goodToKnow_short_desc_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['goodToKnow_desc_en'],
                        'mm' => $siteSettingData['goodToKnow_desc_mm'] ?? $siteSettingData['goodToKnow_desc_en'],
                    ],
                    'action' => new LinkResource($siteSetting->gtoKLink),
                    'image'  => $siteSetting->goodToKnow_image ? url('storage/'.$siteSetting->goodToKnow_image) : null,
                ],
                'footer' => null
            ];

            return response()->json($groupedData);
        } else {
            return response()->json([], 404);
        }
    }

    public function getAbout()
    {
        $siteSetting = SiteSetting::first();
        if (! $siteSetting) {
            return response()->json([], 404);
        }
        $siteSettingData = $siteSetting->toArray();



        $aboutData = [
            'title' => [
                'en' => $siteSettingData['us_title_en'],
                'mm' => $siteSettingData['us_title_mm'] ?? $siteSettingData['us_title_en'],
            ],
            'desc' => [
                'en' => $siteSettingData['us_desc_en'],
                'mm' => $siteSettingData['us_desc_mm'] ?? $siteSettingData['us_desc_en'],
            ],
            'mvv'    => $siteSettingData['us_mvv'],
            'banner' => [
                'title' => [
                    'en' => $siteSettingData['us_banner_title_en'],
                    'mm' => $siteSettingData['us_banner_title_mm'] ?? $siteSettingData['us_banner_title_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_banner_desc_en'],
                    'mm' => $siteSettingData['us_banner_desc_mm'] ?? $siteSettingData['us_banner_desc_en'],
                ],
                'action' => $siteSetting->bannerLink ? new LinkResource($siteSetting->bannerLink) : null,
                'image'  => $siteSettingData['us_banner_image'] ? url('storage/'.$siteSetting['us_banner_image']) : null,
            ],
            'first_contact' => [
                'title' => [
                    'en' => $siteSettingData['us_first_contact_title_en'],
                    'mm' => $siteSettingData['us_first_contact_title_mm'] ?? $siteSettingData['us_first_contact_title_en'],
                ],
                'sub_title' => [
                    'en' => $siteSettingData['us_first_contact_sub_title_en'],
                    'mm' => $siteSettingData['us_first_contact_sub_title_mm'] ?? $siteSettingData['us_first_contact_sub_title_en'],
                ],
                'note' => [
                    'en' => $siteSettingData['us_first_contact_note_en'],
                    'mm' => $siteSettingData['us_first_contact_note_mm'] ?? $siteSettingData['us_first_contact_note_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_first_contact_desc_en'],
                    'mm' => $siteSettingData['us_first_contact_desc_mm'] ?? $siteSettingData['us_first_contact_desc_en'],
                ],
                'image' => $siteSettingData['us_first_contact_image'] ?  url('storage/'.$siteSettingData['us_first_contact_image']) : null,
            ],
            'second_contact' => [
                'title' => [
                    'en' => $siteSettingData['us_second_contact_title_en'],
                    'mm' => $siteSettingData['us_second_contact_title_mm'] ?? $siteSettingData['us_second_contact_title_en'],
                ],
                'sub_title' => [
                    'en' => $siteSettingData['us_second_contact_sub_title_en'],
                    'mm' => $siteSettingData['us_second_contact_sub_title_mm'] ?? $siteSettingData['us_second_contact_sub_title_en'],
                ],
                'note' => [
                    'en' => $siteSettingData['us_second_contact_note_en'],
                    'mm' => $siteSettingData['us_second_contact_note_mm'] ?? $siteSettingData['us_second_contact_note_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_second_contact_desc_en'],
                    'mm' => $siteSettingData['us_second_contact_desc_mm'] ?? $siteSettingData['us_second_contact_desc_en'],
                ],
                'image' => $siteSettingData['us_second_contact_image'] ?  url('storage/'.$siteSettingData['us_second_contact_image']) : null,
            ],

            'footer' => [
                'title' => [
                    'en' => $siteSettingData['us_footer_title_en'],
                    'mm' => $siteSettingData['us_footer_title_mm'] ?? $siteSettingData['us_footer_title_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_footer_desc_en'],
                    'mm' => $siteSettingData['us_footer_desc_mm'] ?? $siteSettingData['us_footer_desc_en'],
                ],
                'action' => $siteSetting->footerLink ?  new LinkResource($siteSetting->footerLink) : null,
                'image'  => $siteSettingData['us_footer_image'] ?  url('storage/'.$siteSettingData['us_footer_image']) : null,
            ],

        ];

        return response()->json($aboutData);
    }

    public function getHomePage()
    {
        $page = HomePage::first();
        $arr = [
            'banner'        => [],
            'video'         => [],
            'main'          => [],
            'category_list' => [],
            'middle_img'    => [],
            'good_to_knows' => [],
            'prj_ref'       => [],
        ];
        if ($page->bannerDetails) {
            $arr['banner'] = BannerDetailResource::collection($page->bannerDetails);
        }
        $video = [
            'link'  => $page->video_link,
            'title' => [
                'en' => $page->video_main_title_en,
                'mm' => $page->video_main_title_mm],
            'desc' => [
                'en' => $page->video_full_desc_en,
                'mm' => $page->video_full_desc_mm,
            ],
            'action_status' => $page->video_action_status === 1 ? false : true,
            'action'        => $page->videoLink ? new LinkResource($page->videoLink) : null,

        ];
        $arr['video'] = $video;

        $page_main = [
            'title' => [
                'en' => $page->main_title_en,
                'mm' => $page->main_title_mm,
            ],
            'desc' => [
                'en' => $page->page_desc_en,
                'mm' => $page->page_desc_mm,
            ],
        ];
        $arr['main'] = $page_main;
        $cate_list = [];

        if (! is_null($page->category_list)) {
            $cate_list = collect(json_decode($page->category_list));
        }


        $main_categories = MainCategory::whereIn('id', $cate_list)
                            ->get();
        $list = $cate_list->map(function($id) use ( $main_categories){
            return $main_categories->where('id', $id)->first();
        });

        $arr['category_list'] = MainCategoryresource::collection($list);

        $arr['middle_img'] = [
            'image'         => url('storage/'.$page->m_img),
            'action_status' => $page->m_img_action_status === 0 ? false : true,
            'action'        => $page->imgLink ? new LinkResource($page->imgLink) : null,
        ];

        $arr['good_to_knows'] = GoodToKnowListResource::collection(
            GoodToKnow::whereIn('id', (! is_null($page->good_to_knows)) ? json_decode($page->good_to_knows) : [])->get()
        );

        $arr['prj_ref'] = MainCategoryresource::collection(
            MainCategory::whereIn('id', (! is_null($page->prj_ref)) ? json_decode($page->prj_ref) : [])->get()
        );

        $arr['footer'] = is_null($page->footer()) ? null : new FooterResource($page->footer());

        return $arr;
    }
}
