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
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('main_field_id');
            $table->foreign('product_id')->references('id')
                    ->on('products')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->foreign('main_field_id')->references('id')
                    ->on('main_fields')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_details');
    }
};
