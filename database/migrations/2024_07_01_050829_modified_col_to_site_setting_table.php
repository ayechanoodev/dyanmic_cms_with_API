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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->text('us_first_contact_note_en')->nullable()->change();
            $table->text('us_first_contact_note_mm')->nullable()->change();
            $table->text('us_first_contact_desc_en')->nullable()->change();
            $table->text('us_first_contact_desc_mm')->nullable()->change();

            $table->text('us_second_contact_note_en')->nullable()->change();
            $table->text('us_second_contact_note_mm')->nullable()->change();
            $table->text('us_second_contact_desc_en')->nullable()->change();
            $table->text('us_second_contact_desc_mm')->nullable()->change();

            $this->checkExistdrop('us_first_contact_title_en');
            $this->checkExistdrop('us_first_contact_title_mm');


            $this->checkExistdrop('us_second_contact_title_en');
            $this->checkExistdrop('us_second_contact_title_mm');

            $table->text('us_first_contact_title_en')->nullable();
            $table->text('us_first_contact_title_mm')->nullable();

            $table->text('us_second_contact_title_en')->nullable();
            $table->text('us_second_contact_title_mm')->nullable();


            $this->checkExistdrop('us_footer_title_en');
            $this->checkExistdrop('us_footer_title_mm');
            $this->checkExistdrop('us_footer_desc_en');
            $this->checkExistdrop('us_footer_desc_mm');
            $this->checkExistdrop('us_footer_image');
            $this->checkExistdrop('contact_us_sub_title_en');
            $this->checkExistdrop('contact_us_sub_title_mm');


            $table->string('us_footer_title_en')->nullable();
            $table->string('us_footer_title_mm')->nullable();
            $table->text('us_footer_desc_en')->nullable();
            $table->text('us_footer_desc_mm')->nullable();
            $table->string('us_footer_image')->nullable();

            $table->string('contact_us_sub_title_en')->nullable();
            $table->string('contact_us_sub_title_mm')->nullable();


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
        Schema::table('site_settings', function (Blueprint $table) {
            //
        });
    }
};
