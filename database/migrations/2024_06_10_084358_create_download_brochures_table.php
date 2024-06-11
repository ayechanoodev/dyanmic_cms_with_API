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
        if (! Schema::hasTable('download_brochures')) {
            Schema::create('download_brochures', function (Blueprint $table): void {
                $table->id();
                $table->string('title_en');
                $table->string('title_mm')->nullable()->default(null);
                $table->string('image')->nullable()->default(null);
                $table->string('download_file')->nullable()->default(null);

                $table->unsignedBigInteger('download_category_id')->nullable();
                $table->foreign('download_category_id')->references('id')->on('download_categories')->onDelete('set null');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_brochures');
    }
};
