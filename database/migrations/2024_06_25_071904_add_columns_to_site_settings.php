<?php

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
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('contact_us_footer_title_en')->nullable()->default('');
            $table->string('contact_us_footer_title_mm')->nullable()->default('');
            $table->text('contact_us_footer_desc_en')->nullable();
            $table->text('contact_us_footer_desc_mm')->nullable();
            $table->string('contact_us_footer_action')->nullable()->default('');
            $table->string('contact_us_footer_image')->nullable()->default('');

            if (Schema::hasColumn('site_settings', 'banner_action')) {
                $table->string('banner_action_title_en')->nullable()->default('');
                $table->string('banner_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'footer_action')) {
                $table->string('footer_action_title_en')->nullable()->default('');
                $table->string('footer_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'us_banner_action')) {
                $table->string('us_banner_action_title_en')->nullable()->default('');
                $table->string('us_banner_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'us_footer_action')) {
                $table->string('us_footer_action_title_en')->nullable()->default('');
                $table->string('us_footer_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'quote_action')) {
                $table->string('quote_action_title_en')->nullable()->default('');
                $table->string('quote_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'goodToKnow_action')) {
                $table->string('goodToKnow_action_title_en')->nullable()->default('');
                $table->string('goodToKnow_action_title_mm')->nullable()->default('');
            }
            if (Schema::hasColumn('site_settings', 'contact_us_footer_action')) {
                $table->string('contact_us_footer_action_title_en')->nullable()->default('');
                $table->string('contact_us_footer_action_title_mm')->nullable()->default('');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            //
        });
    }
};
