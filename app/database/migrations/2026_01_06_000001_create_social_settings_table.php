<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSocialSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('social_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('twitter_timeline_url')->nullable();
            $table->timestamps();
        });

        // Create default row if empty
        \App\SocialSetting::firstOrCreate([
            'id' => 1,
        ], [
            'twitter_timeline_url' => 'https://twitter.com/Sa1_Gar1',
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('social_settings');
    }
}
