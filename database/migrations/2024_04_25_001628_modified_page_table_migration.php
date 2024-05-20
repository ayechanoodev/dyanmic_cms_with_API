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
            if (Schema::hasColumn('pages', 'title')) {
                $table->renameColumn('title', 'title_en');
            }
            if (Schema::hasColumn('pages', 'short_desc')) {
                $table->renameColumn('short_desc', 'desc_en');
            }
            if (! Schema::hasColumn('pages', 'title_mm')) {
                $table->text('title_mm');
            }

            if (! Schema::hasColumn('pages', 'desc_mm')) {
                $table->text('desc_mm');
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
