<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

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

    public function getSupport(){
        $siteSetting = SiteSetting::first();

        if ($siteSetting) {
            $siteSettingData = $siteSetting->toArray();
            $groupedData = [
                'banner' => [
                    'en' => [
                        'title' => $siteSettingData['banner_title_en'],
                        'desc'  => $siteSettingData['banner_desc_en'],
                    ],
                    'mm' => [
                        'title' => $siteSettingData['banner_title_mm'],
                        'desc'  => $siteSettingData['banner_desc_mm'],
                    ],
                    'action' => $siteSettingData['banner_action'],
                ],
                'quote' => [
                    'en' => [
                        'title' => $siteSettingData['quote_title_en'],
                        'short_desc' => $siteSettingData['quote_short_desc_en'],
                        'desc'  => $siteSettingData['quote_desc_en'],
                    ],
                    'mm' => [
                        'title' => $siteSettingData['quote_title_mm'],
                        'short_desc' => $siteSettingData['quote_short_desc_mm'],
                        'desc'  => $siteSettingData['quote_desc_mm'],
                    ],
                    'action' => $siteSettingData['quote_action'],
                    'image'  => $siteSettingData['quote_image'],
                ],
                'goodToKnow' => [
                    'en' => [
                        'title' => $siteSettingData['goodToKnow_title_en'],
                        'short_desc' => $siteSettingData['goodToKnow_short_desc_en'],
                        'desc'  => $siteSettingData['goodToKnow_desc_en'],
                    ],
                    'mm' => [
                        'title' => $siteSettingData['goodToKnow_title_mm'],
                        'short_desc' => $siteSettingData['goodToKnow_short_desc_mm'],
                        'desc'  => $siteSettingData['goodToKnow_desc_mm'],
                    ],
                    'action' => $siteSettingData['goodToKnow_action'],
                    'image'  => $siteSettingData['goodToKnow_image'],
                ],
            ];

            return response()->json($groupedData);
        } else {
            return response()->json([], 404);
        }
    }

    public function  getAbout() {
        $siteSetting = SiteSetting::first();
        if(!$siteSetting){
            return response()->json([], 404);
        }
        $siteSettingData = $siteSetting->toArray();
        dd($siteSetting);

    }
    
}
