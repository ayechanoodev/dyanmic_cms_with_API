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
        Schema::table('home_pages', function (Blueprint $table): void {
//            $table->string('contactus_footer_title_en')->nullable()->default('');
//            $table->string('contactus_footer_title_mm')->nullable()->default('');
//            $table->text('contactus_footer_desc_en')->nullable();
//            $table->text('contactus_footer_desc_mm')->nullable();
//
//            $table->boolean('contactus_footer_action_exist')->default(false);
//            $table->string('contactus_footer_image')->nullable()->default('');
//
//            $table->boolean('support_banner_action_exist')->default(false);
//            $table->boolean('support_footer_action_exist')->default(false);
//            $table->boolean('us_banner_action_exist')->default(false);
//            $table->boolean('us_footer_action_exist')->default(false);
//
//            $table->boolean('support_quote_action_exist')->default(false);
//            $table->boolean('support_goodToKnow_action_exist')->default(false);


            if($table)
            $this->checkExistdrop('banner_title_en');
            $this->checkExistdrop('banner_title_mm');
            $this->checkExistdrop('banner_desc_en');
            $this->checkExistdrop('banner_desc_mm');
            $this->checkExistdrop('banner_action');
            $this->checkExistdrop('banner_image');

            $this->checkExistdrop('footer_title_en');
            $this->checkExistdrop('footer_title_mm');
            $this->checkExistdrop('footer_desc_en');
            $this->checkExistdrop('footer_desc_mm');
            $this->checkExistdrop('footer_action');
            $this->checkExistdrop('footer_image');

            // 'us_footer_title_en', 'us_footer_title_mm', 'us_footer_desc_en', 'us_footer_desc_mm', 'us_footer_image','us_footer_action',

            $this->checkExistdrop('quote_title_en');
            $this->checkExistdrop('quote_title_mm');
            $this->checkExistdrop('quote_short_desc_en');
            $this->checkExistdrop('quote_short_desc_mm');
            $this->checkExistdrop('quote_desc_en');
            $this->checkExistdrop('quote_desc_mm');
            $this->checkExistdrop('quote_action');
            $this->checkExistdrop('quote_image');

            $this->checkExistdrop('goodToKnow_title_en');
            $this->checkExistdrop('goodToKnow_title_mm');
            $this->checkExistdrop('goodToKnow_short_desc_en');
            $this->checkExistdrop('goodToKnow_short_desc_mm');
            $this->checkExistdrop('goodToKnow_desc_en');
            $this->checkExistdrop('goodToKnow_desc_mm');
            $this->checkExistdrop('goodToKnow_action');
            $this->checkExistdrop('goodToKnow_image');







        });
    }

    public  function checkExistdrop($col){
        if(Schema::hasColumn('site_settings', $col)){
            Schema::table('site_settings', function (Blueprint $table) use ($col)
            {
                $table->dropColumn($col);
            });
        }
    }




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
