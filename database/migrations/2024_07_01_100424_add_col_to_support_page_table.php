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

            $table->text('us_first_contact_sub_title_en')->nullable();
            $table->text('us_first_contact_sub_title_mm')->nullable();
            $table->text('us_second_contact_sub_title_en')->nullable();
            $table->text('us_second_contact_sub_title_mm')->nullable();
        });

        Schema::table('supportpages', function (Blueprint $table) {
            $table->string('banner_image')->nullable();

        });
    }

//    public  function checkcol($table, $col){
//        if(Schema::hasTable($table)){
//            if(!Schema::hasColumn($table, $col)){
//                return true;
//            }else{
//                return false;
//            }
//        }
//    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supportpages', function (Blueprint $table) {
            //
        });
    }
};
