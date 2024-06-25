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
        Schema::table('home_pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('home_pages', 'category_list')) {
                $table->json('category_list')->nullable();
                $table->integer('card_style')->nullable();
                $table->integer('card_type')->nullable();
            } else {
                $table->json('category_list')->nullable()->change();
                $table->integer('card_style')->nullable()->change();
                $table->integer('card_type')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_pages', function (Blueprint $table): void {
            //
        });
    }
};
