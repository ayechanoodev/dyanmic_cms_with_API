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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('application')->nullable();
            $table->string('segmentation')->nullable();
            $table->string('overview')->nullable();
            $table->string('specification')->nullable();
            $table->string('feature')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('category_id');
            // $table->foreign('category_id')
            //         ->references('id')
            //         ->on('main_categories');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
