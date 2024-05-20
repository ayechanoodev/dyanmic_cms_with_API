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
        Schema::table('pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('pages', 'card_style')) {
                $table->integer('card_style')->nullable();
            }

            if (! Schema::hasColumn('pages', 'card_image_style')) {
                $table->integer('card_image_style')->nullable();
            }

            if (! Schema::hasColumn('pages', 'direct_products')) {
                $table->integer('direct_products')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            //
        });
    }
};
