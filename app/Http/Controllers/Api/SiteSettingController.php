<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
            // Remove unwanted keys and merge privacy_policy_en and privacy_policy_mm into privacy_policy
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
                    'action' => [
                        'en' => $siteSettingData['banner_action'],
                        'mm' => $siteSettingData['banner_action'],
                    ],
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
                    'action' => [
                        'en' => $siteSettingData['quote_action'],
                        'mm' => $siteSettingData['quote_action'],
                    ],
                    'image' => [
                        'en' => $siteSettingData['quote_image'],
                        'mm' => $siteSettingData['quote_image'],
                    ],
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
                    'action' => [
                        'en' => $siteSettingData['goodToKnow_action'],
                        'mm' => $siteSettingData['goodToKnow_action'],
                    ],
                    'image' => [
                        'en' => $siteSettingData['goodToKnow_image'],
                        'mm' => $siteSettingData['goodToKnow_image'],
                    ],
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
            'about_us' => [
                'title' => [
                    'en' => $siteSettingData['us_title_en'],
                    'mm' => $siteSettingData['us_title_mm'] ?? $siteSettingData['us_title_en'],
                ],
                'desc' => [
                    'en' => $siteSettingData['us_desc_en'],
                    'mm' => $siteSettingData['us_desc_mm'] ?? $siteSettingData['us_desc_en'],
                ],
                'banner_image' => [
                    'en' => $siteSettingData['us_banner_image'],
                    'mm' => $siteSettingData['us_banner_image'],
                ],
                'mvv'           => $siteSettingData['us_mvv'],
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
                    'image' => [
                        'en' => $siteSettingData['us_first_contact_image'],
                        'mm' => $siteSettingData['us_first_contact_image'],
                    ],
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
                    'image' => [
                        'en' => $siteSettingData['us_second_contact_image'],
                        'mm' => $siteSettingData['us_second_contact_image'],
                    ],
                ],
            ],

        ];

        return response()->json($aboutData);
    }
}
