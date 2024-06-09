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
        Schema::create('contacts', function (Blueprint $table): void {
            $table->id();
            $table->string('title_en');
            $table->string('title_mm');
            $table->string('address_en');
            $table->string('address_mm');
            $table->string('phone', 20);
            $table->string('email');
            $table->string('opening_time');
            $table->string('link')->nullable()->comment('Google Map Link');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('footer_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
