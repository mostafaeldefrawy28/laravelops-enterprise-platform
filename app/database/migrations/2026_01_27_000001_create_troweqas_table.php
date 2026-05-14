<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the troweqas table.
 *
 * This table stores information about «ترويقة» episodes uploaded from the
 * control panel. Each entry has a title to describe the episode and a
 * path to the video file saved on the public storage disk. Timestamps
 * are included so that entries can be sorted chronologically.
 */
class CreateTroweqasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('troweqas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            // Stores the relative path to the uploaded video on the public disk
            $table->string('video');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('troweqas');
    }
}
