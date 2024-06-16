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
        if(Schema::hasTable('link_complications')){
            Schema::dropIfExists('link_complications');
        }
        Schema::create('link_complications', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->nullable();
            $table->string('title_mm')->nullable();
            $table->text('action')->nullable();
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
