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
            if (Schema::hasColumn('pages', 'link_one_id')) {
                $table->dropForeign(['link_one_id']);
                $table->dropColumn('link_one_id');
            }
            if (Schema::hasColumn('pages', 'link_two_id')) {
                $table->dropForeign(['link_two_id']);
                $table->dropColumn('link_two_id');
            }
            if (Schema::hasColumn('pages', 'link_three_id')) {
                $table->dropForeign(['link_three_id']);
                $table->dropColumn('link_three_id');
            }
            if (Schema::hasColumn('pages', 'link_four_id')) {
                $table->dropForeign(['link_four_id']);
                $table->dropColumn('link_four_id');
            }
            if (Schema::hasColumn('pages', 'link_five_id')) {
                $table->dropForeign(['link_five_id']);
                $table->dropColumn('link_five_id');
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
