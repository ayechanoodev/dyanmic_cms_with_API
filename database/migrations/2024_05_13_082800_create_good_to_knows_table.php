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
        Schema::create('good_to_knows', function (Blueprint $table): void {
            $table->id();
            $table->string('cover_title_en');
            $table->string('cover_title_mm')->nullable();
            $table->text('cover_desc_en');
            $table->text('cover_desc_mm')->nullable();

            $table->string('main_title_en');
            $table->string('main_title_mm')->nullable();
            $table->longText('main_desc_en');
            $table->longText('main_desc_mm')->nullable();

            $table->string('slug')->uniqid();
            $table->string('image')->nullable();
            $table->boolean('is_active')->nullable()->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('good_to_knows');
    }
};
