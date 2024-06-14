<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->longText('privacy_policy_en')->nullable()->default('');
            $table->longText('privacy_policy_mm')->nullable()->default('');
            $table->string('phone')->nullable()->default('');
            $table->string('facebook')->nullable()->default('');
            $table->string('youtube')->nullable()->default('');
            $table->string('email')->nullable()->default('');

            $table->string('banner_title_en')->nullable()->default('');
            $table->string('banner_title_mm')->nullable()->default('');
            $table->text('banner_desc_en')->nullable();
            $table->text('banner_desc_mm')->nullable();
            $table->string('banner_action')->nullable()->default('');
            $table->string('banner_image')->nullable()->default('');

            $table->string('footer_title_en')->nullable()->default('');
            $table->string('footer_title_mm')->nullable()->default('');
            $table->text('footer_desc_en')->nullable();
            $table->text('footer_desc_mm')->nullable();
            $table->string('footer_action')->nullable()->default('');
            $table->string('footer_image')->nullable()->default('');

            // 'us_footer_title_en', 'us_footer_title_mm', 'us_footer_desc_en', 'us_footer_desc_mm', 'us_footer_image','us_footer_action',

            $table->string('quote_title_en')->nullable()->default('');
            $table->string('quote_title_mm')->nullable()->default('');
            $table->string('quote_short_desc_en')->nullable()->default('');
            $table->string('quote_short_desc_mm')->nullable()->default('');
            $table->text('quote_desc_en')->nullable();
            $table->text('quote_desc_mm')->nullable();
            $table->string('quote_action')->nullable()->default('');
            $table->string('quote_image')->nullable()->default('');

            $table->string('goodToKnow_title_en')->nullable()->default('');
            $table->string('goodToKnow_title_mm')->nullable()->default('');
            $table->string('goodToKnow_short_desc_en')->nullable()->default('');
            $table->string('goodToKnow_short_desc_mm')->nullable()->default('');
            $table->text('goodToKnow_desc_en')->nullable();
            $table->text('goodToKnow_desc_mm')->nullable();
            $table->string('goodToKnow_action')->nullable()->default('');
            $table->string('goodToKnow_image')->nullable()->default('');

            $table->string('us_banner_title_en')->nullable()->default('');
            $table->string('us_banner_title_mm')->nullable()->default('');
            $table->longText('us_banner_desc_en')->nullable()->default('');
            $table->longText('us_banner_desc_mm')->nullable()->default('');
            $table->string('us_banner_action')->nullable()->default('');
            $table->string('us_banner_image')->nullable()->default(false);

            $table->string('us_footer_title_en')->nullable()->default('');
            $table->string('us_footer_title_mm')->nullable()->default('');
            $table->longText('us_footer_desc_en')->nullable()->default('');
            $table->longText('us_footer_desc_mm')->nullable()->default('');
            $table->string('us_footer_action')->nullable()->default('');
            $table->string('us_footer_image')->nullable()->default(false);

            $table->string('us_title_en')->nullable()->default('');
            $table->string('us_title_mm')->nullable()->default('');
            $table->longText('us_desc_en')->nullable()->default('');
            $table->longText('us_desc_mm')->nullable()->default('');
            $table->json('us_mvv')->nullable();

            $table->string('us_first_contact_title_en')->nullable()->default('');
            $table->string('us_first_contact_title_mm')->nullable()->default('');
            $table->string('us_first_contact_note_en')->nullable()->default('');
            $table->string('us_first_contact_note_mm')->nullable()->default('');
            $table->string('us_first_contact_desc_en')->nullable()->default('');
            $table->string('us_first_contact_desc_mm')->nullable()->default('');
            $table->string('us_first_contact_image')->nullable()->default(null);

            $table->string('us_second_contact_title_en')->nullable()->default('');
            $table->string('us_second_contact_title_mm')->nullable()->default('');
            $table->string('us_second_contact_note_en')->nullable()->default('');
            $table->string('us_second_contact_note_mm')->nullable()->default('');
            $table->string('us_second_contact_desc_en')->nullable()->default('');
            $table->string('us_second_contact_desc_mm')->nullable()->default('');
            $table->string('us_second_contact_image')->nullable()->default(null);

            $table->timestamps();
        });

        SiteSetting::create([
            'privacy_policy_en' => '',
            'privacy_policy_mm' => '',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
