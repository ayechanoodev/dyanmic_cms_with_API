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


        Schema::create('footerdetails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('footer_id');

            $table->string('image')->nullable();
            $table->text('title')->nullable();
            $table->longText('desc')->nullable();

            $table->boolean('action_link_exist')->default(true);
            $table->integer('action_link_type')->default(1);
            $table->text('action_link')->nullable();

            $table->foreign('footer_id')
                    ->references('id')
                    ->on('footers')
                    ->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footerdetails');
    }
};
