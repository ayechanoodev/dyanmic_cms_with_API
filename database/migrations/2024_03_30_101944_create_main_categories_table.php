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
        Schema::create('main_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('type_id');
            $table->string('nav_en_title')->nullable();
            $table->string('nav_mm_title')->nullable();

            $table->string('cover_en_title')->nullable();
            $table->string('cover_mm_title')->nullable();

            $table->string('sub_cover_en_title')->nullable();
            $table->string('sub_cover_mm_title')->nullable();

            $table->text('cover_en_desc')->nullable();
            $table->text('cover_mm_desc')->nullable();
            $table->string('cover_img')->nullable();
            $table->string('cover_en_link_name')->nullable();
            $table->string('cover_mm_link_name')->nullable();
            $table->string('slug');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->foreign('type_id')
                ->references('id')
                ->on('types')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_categories');
    }
};
