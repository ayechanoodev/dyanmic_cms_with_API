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
        Schema::create('bannerdetails', function (Blueprint $table): void {
            $table->id();
            $table->text('title_en')->nullable();
            $table->text('title_mm')->nullable();
            $table->text('desc_en')->nullable();
            $table->text('desc_mm')->nullable();
            $table->text('image')->nullable();
            $table->boolean('action_exist')->nullable();
            $table->text('slug')->nullable();
            $table->unsignedBigInteger('main_category_id')->nullable();
            $table->unsignedBigInteger('banner_id');
            $table->foreign('banner_id')
                ->references('id')
                ->on('banners')
                ->onDelete('cascade');
            $table->foreign('main_category_id')
                ->references('id')
                ->on('main_categories')
                ->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bannerdetails');
    }
};
