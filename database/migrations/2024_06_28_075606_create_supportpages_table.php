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
        if(!Schema::hasTable('supportpages')){


        Schema::create('supportpages', function (Blueprint $table) {
            $table->id();
            $table->string('banner_title_en')->nullable()->default('');
            $table->string('banner_title_mm')->nullable()->default('');
            $table->text('banner_desc_en')->nullable();
            $table->text('banner_desc_mm')->nullable();

            $table->string('support_title_en')->nullable();
            $table->string('support_title_mm')->nullable();

            $table->text('support_desc_en')->nullable();
            $table->text('support_desc_mm')->nullable();


            $table->string('goodToKnow_title_en')->nullable()->default('');
            $table->string('goodToKnow_title_mm')->nullable()->default('');
            $table->string('goodToKnow_short_desc_en')->nullable()->default('');
            $table->string('goodToKnow_short_desc_mm')->nullable()->default('');
            $table->text('goodToKnow_desc_en')->nullable();
            $table->text('goodToKnow_desc_mm')->nullable();
            $table->string('goodToKnow_image')->nullable();


            $table->string('quote_title_en')->nullable()->default('');
            $table->string('quote_title_mm')->nullable()->default('');
            $table->string('quote_short_desc_en')->nullable()->default('');
            $table->string('quote_short_desc_mm')->nullable()->default('');
            $table->text('quote_desc_en')->nullable();
            $table->text('quote_desc_mm')->nullable();
            $table->string('quote_image')->nullable();


            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supportpages');
    }
};
