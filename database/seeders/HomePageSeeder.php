<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Bannerdetail;
use App\Models\HomePage;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homepage = HomePage::first();
        if (! $homepage) {
            $homepage = HomePage::create(
                [
                    'main_title_en'         => null,
                    'main_title_mm'         => null,
                    'page_desc_en'          => null,
                    'page_desc_mm'          => null,
                    'page_action_status'    => false,
                    'video_main_title_en'   => null,
                    'video_main_title_mm'   => null,
                    'video_full_desc_en'    => null,
                    'video_full_desc_mm'    => null,
                    'video_action_status'   => false,
                    'good_to_knows'         => null,
                    'blog_action_status'    => false,
                    'prj_ref'               => null,
                    'prj_ref_title_en'      => null,
                    'prj_ref_title_mm'      => null,
                    'prj_ref_desc_en'       => null,
                    'prj_ref_desc_mm'       => null,
                    'prj_ref_action_status' => false,
                    'm_img'                 => null,
                    'm_img_action_status'   => false,
                    'footer_id'             => null,
                    'category_list'         => null,
                ]
            );

            if ($homepage->banner) {
                $banner = $homepage->banner;
            } else {
                $banner = Banner::create([
                    'name'         => 'DKSH Home Page',
                    'home_page_id' => $homepage->id,
                    'default_page' => true,
                ]);
            }

            for ($i = 0; $i < 5; $i++) {
                $temp_arr = [
                    'banner_id' => $banner->id,
                    'title_mm'  => '',
                    'title_en'  => '',
                    'desc_en'   => '',
                    'desc_mm'   => '',
                    'image'     => '',
                ];
                Bannerdetail::create($temp_arr);
            }

        }


    }
}
