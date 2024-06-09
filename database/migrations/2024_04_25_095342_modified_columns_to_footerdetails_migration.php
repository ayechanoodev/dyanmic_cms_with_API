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
        Schema::table('footerdetails', function (Blueprint $table): void {
            if (Schema::hasColumn('footerdetails', 'title')) {
                $table->renameColumn('title', 'title_en')->nullable();
            }

            if (Schema::hasColumn('footerdetails', 'desc')) {
                $table->renameColumn('desc', 'desc_en')->nullable();
            }

            if (Schema::hasColumn('bannerdetails', 'title_mm')) {
                $table->text('title_mm')->nullable();
            }
            if (Schema::hasColumn('bannerdetails', 'desc_mm')) {
                $table->text('desc_mm')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('footerdetails', function (Blueprint $table): void {
            //
        });
    }
};
