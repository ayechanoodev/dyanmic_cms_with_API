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
        Schema::table('footers', function (Blueprint $table): void {
            if (! Schema::hasColumn('footers', 'title_en')) {
                $table->text('title_en')->nullable();
            }
            if (! Schema::hasColumn('footers', 'desc_en')) {
                $table->text('desc_en')->nullable();
            }
            if (! Schema::hasColumn('footers', 'title_mm')) {
                $table->text('title_mm')->nullable();
            }
            if (! Schema::hasColumn('footers', 'desc_mm')) {
                $table->text('desc_mm')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('footers', function (Blueprint $table): void {
            //
        });
    }
};
