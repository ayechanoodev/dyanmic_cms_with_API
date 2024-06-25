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
        if (Schema::hasTable('link_complications')) {
            Schema::dropIfExists('link_complications');
        }

        Schema::create('link_complications', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('model_id')->nullable();
            //            for App\Models\Page, App\Models\HomePage
            $table->string('model_type')->nullable();
            $table->integer('type_id')->nullable()->default(1);

            //            grade for level
            $table->integer('grade')->nullable()->default(1);

            $table->string('title_en')->nullable();
            $table->string('title_mm')->nullable();
            $table->boolean('is_internal')->default(false);
            $table->unsignedBigInteger('main_category_id')->nullable();
            $table->foreign('main_category_id')
                ->references('id')
                ->on('main_categories');

            $table->text('value')->nullable();

            //              1 for external url, 2 for phone, 3 for internal url
            $table->integer('action_type')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('link_complications');
    }
};
