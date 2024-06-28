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
        Schema::table('banners', function (Blueprint $table): void {
            if (! Schema::hasColumn('banners', 'default_page')) {
                $table->boolean('default_page')->default(false);
            }
            if (! Schema::hasColumn('banners', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('banners', 'model_type')) {
                $table->string('model_type')->nullable();
            }
            if (! Schema::hasColumn('banners', 'home_page_id')) {
                $table->unsignedBigInteger('home_page_id')->nullable();
                $table->foreign('home_page_id')
                    ->references('id')
                    ->on('home_pages');
            } else {
                $table->unsignedBigInteger('home_page_id')->nullable();
                $table->foreign('home_page_id')
                    ->references('id')
                    ->on('home_pages');
            }

            if (Schema::hasColumn('banners', 'page_id')) {
                $table->unsignedBigInteger('page_id')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            //
        });
    }
};
