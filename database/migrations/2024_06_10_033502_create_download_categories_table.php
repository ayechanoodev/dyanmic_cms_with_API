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
        if (! Schema::hasTable('download_categories')) {
            Schema::create('download_categories', function (Blueprint $table): void {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title_en');
                $table->string('title_mm')->nullable()->default(null);
                $table->text('desc_en')->nullable()->default(null);
                $table->text('desc_mm')->nullable()->default(null);
                $table->string('image')->nullable()->default(null);
                $table->string('download_file')->nullable()->default(null);
                $table->foreignId('parent_id')->nullable()->constrained('download_categories')->cascadeOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_categories');
    }
};
