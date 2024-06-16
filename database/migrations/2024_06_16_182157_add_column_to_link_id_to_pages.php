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
        Schema::table('pages', function (Blueprint $table) {
            $table->unsignedBigInteger('link_one_id')->nullable();
            $table->unsignedBigInteger('link_two_id')->nullable();
            $table->unsignedBigInteger('link_three_id')->nullable();
            $table->unsignedBigInteger('link_four_id')->nullable();
            $table->unsignedBigInteger('link_five_id')->nullable();
            $table->foreign('link_one_id')
                    ->on('link_complications')
                    ->references('id');
            $table->foreign('link_two_id')
                ->on('link_complications')
                ->references('id');
            $table->foreign('link_three_id')
                ->on('link_complications')
                ->references('id');
            $table->foreign('link_four_id')
                ->on('link_complications')
                ->references('id');
            $table->foreign('link_five_id')
                ->on('link_complications')
                ->references('id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            //
        });
    }
};
