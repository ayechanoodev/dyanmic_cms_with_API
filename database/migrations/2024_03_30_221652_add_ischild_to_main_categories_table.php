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
        if (Schema::hasColumn('main_categories', 'is_child')) {
            Schema::table('main_categories', function (Blueprint $table): void {
                $table->drop('is_child');
            });
        }
        Schema::table('main_categories', function (Blueprint $table): void {
            $table->boolean('is_child')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('main_categories', function (Blueprint $table): void {
            //            $table->boolean('is_child');
        });
    }
};
