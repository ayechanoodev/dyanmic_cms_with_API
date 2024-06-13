<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'privacy_policy_en', 'privacy_policy_mm', 'phone', 'facebook', 'youtube', 'email',
        'banner_title_en', 'banner_title_mm', 'banner_desc_en', 'banner_desc_mm', 'banner_action',
        'quote_title_en', 'quote_title_mm', 'quote_short_desc_en', 'quote_short_desc_mm',
        'quote_desc_en', 'quote_desc_mm', 'quote_action', 'quote_image',
        'goodToKnow_title_en', 'goodToKnow_title_mm', 'goodToKnow_short_desc_en', 'goodToKnow_short_desc_mm',
        'goodToKnow_desc_en', 'goodToKnow_desc_mm', 'goodToKnow_action', 'goodToKnow_image',

        'us_banner_image', 'us_title_en', 'us_desc_en', 'us_title_mm', 'us_desc_mm', 'us_mvv',
        'us_first_contact_title_en', 'us_first_contact_title_mm', 'us_first_contact_note_en',
        'us_first_contact_note_mm', 'us_first_contact_desc_en', 'us_first_contact_desc_mm', 'us_first_contact_image',
        'us_second_contact_title_en', 'us_second_contact_title_mm', 'us_second_contact_note_en',
        'us_second_contact_note_mm', 'us_second_contact_desc_en', 'us_second_contact_desc_mm', 'us_second_contact_image',
    ];

    protected $casts = [
        'us_mvv' => 'array',
    ];
}
