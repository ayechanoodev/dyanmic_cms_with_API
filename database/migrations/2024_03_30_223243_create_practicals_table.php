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
        Schema::create('practicals', function (Blueprint $table) {
            $table->id();
            $table->text('en_title')->nullable();
            $table->text('mm_title')->nullable();
            $table->text('en_desc')->nullable();
            $table->text('mm_desc')->nullable();
            $table->string('cover_img')->nullable();
            $table->string('link_en_name')->nullable();
            $table->string('link_mm_name')->nullable();
            $table->unsignedBigInteger('main_category_id')->nullable();
            $table->string('goto')->nullable();
            $table->timestamps();

            $table->foreign('main_category_id')
                    ->references('id')
                    ->on('main_categories')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
        });
    }





    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practicals');
    }
};
