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
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('contact_us_footer_title_en')->nullable()->default('');
            $table->string('contact_us_footer_title_mm')->nullable()->default('');
            $table->text('contact_us_footer_desc_en')->nullable();
            $table->text('contact_us_footer_desc_mm')->nullable();
            $table->string('contact_us_footer_action')->nullable()->default('');
            $table->string('contact_us_footer_image')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            //
        });
    }
};
