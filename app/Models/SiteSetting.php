<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_title_en', 'banner_title_mm', 'banner_desc_en', 'banner_desc_mm', 'banner_image', 'banner_action',
        'footer_title_en', 'footer_title_mm', 'footer_desc_en', 'footer_desc_mm', 'footer_image', 'footer_action',

        'us_banner_title_en', 'us_banner_title_mm', 'us_banner_desc_en', 'us_banner_desc_mm', 'us_banner_image', 'us_banner_action',
        'us_footer_title_en', 'us_footer_title_mm', 'us_footer_desc_en', 'us_footer_desc_mm', 'us_footer_image', 'us_footer_action',

        'privacy_policy_en', 'privacy_policy_mm', 'phone', 'facebook', 'youtube', 'email',

        'quote_title_en', 'quote_title_mm', 'quote_short_desc_en', 'quote_short_desc_mm',
        'quote_desc_en', 'quote_desc_mm', 'quote_action', 'quote_image',
        'goodToKnow_title_en', 'goodToKnow_title_mm', 'goodToKnow_short_desc_en', 'goodToKnow_short_desc_mm',
        'goodToKnow_desc_en', 'goodToKnow_desc_mm', 'goodToKnow_action', 'goodToKnow_image',

        // $table->string('us_banner_title_en')->nullable()->default('');
        // $table->string('us_banner_title_mm')->nullable()->default('');
        // $table->longText('us_banner_desc_en')->nullable()->default('');
        // $table->longText('us_banner_desc_mm')->nullable()->default('');
        // $table->string('us_banner_action')->nullable()->default('');
        // $table->string('us_banner_image')->nullable()->default(false);

        'us_title_en', 'us_desc_en', 'us_title_mm', 'us_desc_mm', 'us_mvv',
        'us_first_contact_title_en', 'us_first_contact_title_mm', 'us_first_contact_note_en',
        'us_first_contact_note_mm', 'us_first_contact_desc_en', 'us_first_contact_desc_mm', 'us_first_contact_image',
        'us_second_contact_title_en', 'us_second_contact_title_mm', 'us_second_contact_note_en',
        'us_second_contact_note_mm', 'us_second_contact_desc_en', 'us_second_contact_desc_mm', 'us_second_contact_image',

        'contact_us_footer_title_en', 'contact_us_footer_title_mm', 'contact_us_footer_desc_en', 'contact_us_footer_desc_mm',
        'contact_us_footer_action', 'contact_us_footer_image',
    ];

    protected $casts = [
        'us_mvv' => 'array',
    ];
}
