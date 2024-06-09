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
        Schema::table('products', function (Blueprint $table): void {
            $table->text('cover_img')->nullable();
            $table->text('cover_title_en')->nullable();
            $table->text('cover_title_mm')->nullable();
            $table->longText('cover_desc_en')->nullable();
            $table->longText('cover_desc_mm')->nullable();
            $table->boolean('is_popular')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('cover_img');
            $table->dropColumn('cover_title_en');
            $table->dropColumn('cover_title_mm');
            $table->dropColumn('cover_desc_en');
            $table->dropColumn('is_popular');
        });
    }
};
