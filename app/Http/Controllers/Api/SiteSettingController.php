<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerDetailResource;
use App\Http\Resources\FooterResource;
use App\Http\Resources\GoodToKnowListResource;
use App\Http\Resources\GoodToKnowResource;
use App\Http\Resources\LinkResource;
use App\Http\Resources\MainCategoryresource;
use App\Models\GoodToKnow;
use App\Models\HomePage;
use App\Models\MainCategory;
use App\Models\SiteSetting;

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
        $siteSetting = SiteSetting::first();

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
                    'action' => $siteSettingData['banner_action'],
                    'image' => $siteSettingData['banner_image']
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
                    'action' => $siteSettingData['quote_action'],
                    'image' => $siteSettingData['quote_image'],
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
                    'action' => $siteSettingData['goodToKnow_action'],
                    'image' => $siteSettingData['goodToKnow_image'],
                ],
                'footer' => [
                    'title' => [
                        'en' => $siteSettingData['footer_title_en'],
                        'mm' => $siteSettingData['footer_title_mm'] ?? $siteSettingData['footer_title_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['footer_desc_en'],
                        'mm' => $siteSettingData['footer_desc_mm'] ?? $siteSettingData['footer_desc_en'],
                    ],
                    'action' => $siteSettingData['footer_action'],
                    'image' => $siteSettingData['footer_image'],
                ],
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
            'mvv'=> $siteSettingData['us_mvv'],
            'banner' => [
                    'title' => [
                        'en' => $siteSettingData['banner_title_en'],
                        'mm' => $siteSettingData['banner_title_mm'] ?? $siteSettingData['banner_title_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['banner_desc_en'],
                        'mm' => $siteSettingData['banner_desc_mm'] ?? $siteSettingData['banner_desc_en'],
                    ],
                    'action' => $siteSettingData['banner_action'],
                    'image' => $siteSettingData['us_banner_image']
                ],
            'first_contact' => [
                    'title' => [
                        'en' => $siteSettingData['us_first_contact_title_en'],
                        'mm' => $siteSettingData['us_first_contact_title_mm'] ?? $siteSettingData['us_first_contact_title_en'],
                    ],
                    'note' => [
                        'en' => $siteSettingData['us_first_contact_note_en'],
                        'mm' => $siteSettingData['us_first_contact_note_mm'] ?? $siteSettingData['us_first_contact_note_en'],
                    ],
                    'desc' => [
                        'en' => $siteSettingData['us_first_contact_desc_en'],
                        'mm' => $siteSettingData['us_first_contact_desc_mm'] ?? $siteSettingData['us_first_contact_desc_en'],
                    ],
                    'image' => $siteSettingData['us_first_contact_image'],
                ],
            'second_contact' => [
                'title' => [
                    'en' => $siteSettingData['us_second_contact_title_en'],
                    'mm' => $siteSettingData['us_second_contact_title_mm'] ?? $siteSettingData['us_second_contact_title_en'],
                ],
                'note' => [
                    'en' => $siteSettingData['us_second_contact_note_en'],
                    'mm' => $siteSettingData['us_second_contact_note_mm'] ?? $siteSettingData['us_second_contact_note_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_second_contact_desc_en'],
                    'mm' => $siteSettingData['us_second_contact_desc_mm'] ?? $siteSettingData['us_second_contact_desc_en'],
                ],
                'image' => $siteSettingData['us_second_contact_image'],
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
                'action' => $siteSettingData['us_footer_action'],
                'image' => $siteSettingData['us_footer_image'],
            ],

        ];

        return response()->json($aboutData);
    }

    public  function getHomePage()
    {
        $page = HomePage::first();
        $arr = [
            'banner'=> [],
            'video'=> [],
            'main'=> [],
            'category_list'=> [],
            'middle_img'=> [],
            'good_to_knows'=> [],
            'prj_ref'=> [],
            ];
        if($page->bannerDetails){
            $arr['banner'] = BannerDetailResource::collection($page->bannerDetails);
        }
        $video = [
            'link' => $page->video_link,
            'title' => [
                'en' => $page->video_main_title_en,
                'mm' => $page->video_main_title_mm],
            'desc' => [
                    'en' => $page->video_full_desc_en,
                    'mm' => $page->video_full_desc_mm
                ],
            'action_status' => $page->video_action_status == 1 ? false : true,
            'action' => $page->videoLink ? new LinkResource($page->videoLink) : null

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
            ]
        ];
        $arr['main'] = $page_main;
        $cate_list = [];

        if(!is_null($page->category_list)){
            $cate_list = json_decode($page->category_list);
        }

        $main_categories = MainCategory::whereIn('id', $cate_list)->get();
       $arr['category_list'] = MainCategoryresource::collection($main_categories);

       $arr['middle_img'] = [
           'image' => url('storage/'.$page->m_img),
           'action_status' => $page->m_img_action_status == 0 ? false: true,
           'action' => $page->imgLink ? new LinkResource($page->imgLink) : null
       ];


        $arr['good_to_knows'] = GoodToKnowListResource::collection(
            GoodToKnow::whereIn('id',(!is_null($page->good_to_knows)) ?  json_decode($page->good_to_knows) : [])->get());

        $arr['prj_ref'] = MainCategoryresource::collection(
            MainCategory::whereIn('id', (!is_null($page->prj_ref)) ? json_decode($page->prj_ref) : [])->get());


        $arr['footer'] = is_null($page->footer()) ? null : new FooterResource($page->footer());


        return $arr;
    }
}
