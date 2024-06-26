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
        if (Schema::hasTable('home_pages')) {
            if (Schema::hasColumn('banners', 'home_page_id')) {
                Schema::table('banners', function (Blueprint $table): void {
                    $table->dropForeign('banners_home_page_id_foreign');
                    $table->dropColumn('home_page_id');
                });
                Schema::dropIfExists('home_pages');
            }
        }

        Schema::create('home_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('main_title_en')->nullable();
            $table->string('main_title_mm')->nullable();
            $table->text('page_desc_en')->nullable();
            $table->text('page_desc_mm')->nullable();
            $table->boolean('page_action_status')->default(false);

            $table->text('video_link')->nullable();
            $table->string('video_main_title_en')->nullable();
            $table->string('video_main_title_mm')->nullable();
            $table->text('video_full_desc_en')->nullable();
            $table->text('video_full_desc_mm')->nullable();
            $table->boolean('video_action_status')->default(false);

            $table->json('good_to_knows')->nullable();
            $table->boolean('blog_action_status')->default(false);

            $table->json('prj_ref')->nullable();
            $table->string('prj_ref_title_en')->nullable();
            $table->string('prj_ref_title_mm')->nullable();
            $table->string('prj_ref_desc_en')->nullable();
            $table->string('prj_ref_desc_mm')->nullable();
            $table->boolean('prj_ref_action_status')->default(false);

            $table->string('m_img')->nullable();
            $table->boolean('m_img_action_status')->default(false);

            $table->json('category_list')->nullable();
            $table->integer('card_style')->nullable();
            $table->integer('card_type')->nullable();

            $table->unsignedBigInteger('footer_id')->nullable();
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
        if (Schema::hasColumn('banners', 'home_page_id')) {
            Schema::table('banners', function (Blueprint $table): void {
                $table->dropForeign('banners_home_page_id_foreign');
                $table->dropColumn('home_page_id');
            });
            Schema::dropIfExists('home_pages');
        }
    }
};
