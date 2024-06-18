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
        Schema::table('bannerdetails', function (Blueprint $table) {
            $table->string('action_en')->nullable();
            $table->string('action_mm')->nullable();
            $table->string('is_external')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bannerdetails', function (Blueprint $table) {
            //
        });
    }
};
