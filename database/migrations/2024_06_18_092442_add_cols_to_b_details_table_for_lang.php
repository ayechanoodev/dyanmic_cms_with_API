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
        Schema::table('bannerdetails', function (Blueprint $table): void {
            if (! Schema::hasColumn('bannerdetails', 'action_en')) {
                $table->string('action_en')->nullable();
            }

            if (! Schema::hasColumn('bannerdetails', 'action_mm')) {
                $table->string('action_mm')->nullable();
            }

            if (! Schema::hasColumn('bannerdetails', 'is_external')) {
                $table->string('is_external')->default(false);
            }

            if (Schema::hasColumn('bannerdetails', 'is_external')) {
                $table->boolean('is_external')->default(false)->change();
            }
        });

        Schema::table('footerdetails', function (Blueprint $table): void {
            if (! Schema::hasColumn('footerdetails', 'action_en')) {
                $table->string('action_en')->nullable();
            }

            if (! Schema::hasColumn('footerdetails', 'action_mm')) {
                $table->string('action_mm')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bannerdetails', function (Blueprint $table): void {
            //
        });
    }
};
