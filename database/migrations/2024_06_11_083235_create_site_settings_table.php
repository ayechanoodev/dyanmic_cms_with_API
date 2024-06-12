<?php

use App\Models\SiteSetting;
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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->longText('privacy_policy_en')->nullable()->default('');
            $table->longText('privacy_policy_mm')->nullable()->default('');
            $table->string('phone')->nullable()->default('');
            $table->string('facebook')->nullable()->default('');
            $table->string('youtube')->nullable()->default('');
            $table->string('email')->nullable()->default('');


            // contact,contact_footer_id,
            // support [ banner, ]
            $table->timestamps();
        });

        SiteSetting::create([
            'privacy_policy_en'=>'',
            'privacy_policy_mm'=>'',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
