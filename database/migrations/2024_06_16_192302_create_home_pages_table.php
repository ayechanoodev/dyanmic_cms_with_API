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

        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('banner_id')->nullable();
            $table->string('main_title_en')->nullable();
            $table->string('main_title_mm')->nullable();
            $table->string('page_desc_en')->nullable();
            $table->string('page_desc_mm')->nullable();
            $table->unsignedBigInteger('home_page_link_id');

            $table->foreign('banner_id')
                ->references('id')
                ->on('banners');

            $table->foreign('home_page_link_id')
                ->references('id')
                ->on('link_complications');

            $table->text('video_link')->nullable()->default('');
            $table->string('video_main_title_en')->nullable()->default('');
            $table->string('video_main_title_mm')->nullable()->default('');
            $table->text('video_full_desc_en')->nullable()->default('');
            $table->text('video_full_desc_mm')->nullable()->default('');
            $table->boolean('video_action_status')->default(false);
            $table->unsignedBigInteger('video_link_id');
            $table->foreign('video_link_id')
                    ->references('id')
                ->on('link_complications');

            $table->json('good_to_knows')->nullable();
            $table->boolean('blog_action_status')->default(false);
            $table->unsignedBigInteger('blog_link_id');
            $table->foreign('blog_link_id')
                ->references('id')
                ->on('link_complications');

            $table->json('prj_ref')->nullable();
            $table->string('prj_ref_title_en')->nullable();
            $table->string('prj_ref_title_mm')->nullable();
            $table->string('prj_ref_desc_en')->nullable();
            $table->string('prj_ref_desc_mm')->nullable();


            $table->string('m_img')->nullable();
            $table->boolean('m_img_action_status')->default(false);
            $table->unsignedBigInteger('img_link_id');
            $table->foreign('img_link_id')
                ->references('id')
                ->on('link_complications');

            $table->unsignedBigInteger('footer_id');
            $table->foreign('footer_id')
                ->references('id')
                ->on('footers');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
