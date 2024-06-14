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
        Schema::create('enquiries', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('interest_id')->nullable();
            $table->text('interest_desc')->nullable()->default(null);
            $table->unsignedBigInteger('required_id')->nullable();
            $table->unsignedBigInteger('main_categorie_id')->nullable();
            $table->string('other')->nullable()->default(null);
            $table->text('detail')->nullable()->default(null);
            $table->text('name');
            $table->unsignedBigInteger('position_id')->nullable();
            $table->string('phone', 20)->nullable()->default(null);
            $table->string('email');
            $table->text('company_name');
            $table->string('attachment')->nullable();
            $table->timestamps();

            $table->foreign('interest_id')->references('id')->on('interests')->onDelete('set null');
            $table->foreign('required_id')->references('id')->on('requireds')->onDelete('set null');
            $table->foreign('main_categorie_id')->references('id')->on('main_categories')->onDelete('set null');
            $table->foreign('position_id')->references('id')->on('positions')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
